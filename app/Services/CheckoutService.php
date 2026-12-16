<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    private const ALLOWED_TRANSITIONS = [
        Order::STATUS_PENDING => [Order::STATUS_PENDING, Order::STATUS_PROCESSING, Order::STATUS_CANCELLED],
        Order::STATUS_PROCESSING => [Order::STATUS_PROCESSING, Order::STATUS_SHIPPED, Order::STATUS_CANCELLED],
        Order::STATUS_SHIPPED => [Order::STATUS_SHIPPED, Order::STATUS_COMPLETED],
        Order::STATUS_COMPLETED => [Order::STATUS_COMPLETED],
        Order::STATUS_CANCELLED => [Order::STATUS_CANCELLED],
    ];

    /**
     * Execute checkout from the customer's persisted shopping cart.
     *
     * @throws ValidationException
     */
    public function checkout(User $user, array $data): Order
    {
        $cart = Cart::with('items')->where('user_id', $user->id)->first();

        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja Anda masih kosong.',
            ]);
        }

        $requestedItems = $cart->items
            ->map(fn ($item) => [
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
            ])
            ->values()
            ->all();

        return $this->processOrder($user, $requestedItems, $data, $cart);
    }

    /**
     * Execute checkout from explicit items (used by REST API when cart items are supplied directly).
     *
     * @param  array<int, array{product_id: int, quantity: int}>  $items
     *
     * @throws ValidationException
     */
    public function checkoutWithItems(User $user, array $items, array $data): Order
    {
        if (empty($items)) {
            throw ValidationException::withMessages([
                'items' => 'Daftar produk checkout tidak boleh kosong.',
            ]);
        }

        // Merge duplicate product rows before locking so stock checks apply to total quantity.
        $merged = [];
        foreach ($items as $row) {
            $pid = (int) $row['product_id'];
            $qty = (int) $row['quantity'];
            if ($qty < 1) {
                throw ValidationException::withMessages([
                    'items' => 'Jumlah pembelian minimal 1 unit.',
                ]);
            }
            $merged[$pid] = ($merged[$pid] ?? 0) + $qty;
        }

        $normalized = [];
        foreach ($merged as $pid => $qty) {
            $normalized[] = ['product_id' => $pid, 'quantity' => $qty];
        }

        $cart = Cart::where('user_id', $user->id)->first();

        return $this->processOrder($user, $normalized, $data, $cart);
    }

    /**
     * Update order and payment status with transition validation and single-time stock restoration.
     *
     * @throws ValidationException
     */
    public function updateOrderStatus(Order $order, string $newOrderStatus, ?string $newPaymentStatus = null): Order
    {
        return DB::transaction(function () use ($order, $newOrderStatus, $newPaymentStatus) {
            $lockedOrder = Order::with('items')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $allowed = self::ALLOWED_TRANSITIONS[$lockedOrder->order_status] ?? [];
            if (! in_array($newOrderStatus, $allowed, true)) {
                throw ValidationException::withMessages([
                    'order_status' => 'Perubahan status pesanan dari "'.$lockedOrder->order_status.'" ke "'.$newOrderStatus.'" tidak diizinkan.',
                ]);
            }

            if ($newOrderStatus === Order::STATUS_CANCELLED && ! $lockedOrder->stock_restored) {
                $productIds = $lockedOrder->items
                    ->pluck('product_id')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values()
                    ->all();

                if (! empty($productIds)) {
                    $products = Product::withTrashed()
                        ->whereIn('id', $productIds)
                        ->orderBy('id')
                        ->lockForUpdate()
                        ->get()
                        ->keyBy('id');

                    foreach ($lockedOrder->items as $item) {
                        if ($item->product_id && isset($products[$item->product_id])) {
                            $products[$item->product_id]->increment('stock', $item->quantity);
                        }
                    }
                }

                $lockedOrder->stock_restored = true;
            }

            $lockedOrder->order_status = $newOrderStatus;

            if ($newPaymentStatus !== null) {
                $lockedOrder->payment_status = $newPaymentStatus;
            }

            $lockedOrder->save();

            return $lockedOrder->fresh(['items', 'user']);
        });
    }

    /**
     * @param  array<int, array{product_id: int, quantity: int}>  $requestedItems
     */
    private function processOrder(User $user, array $requestedItems, array $data, ?Cart $cart): Order
    {
        return DB::transaction(function () use ($user, $requestedItems, $data, $cart) {
            $productIds = collect($requestedItems)
                ->pluck('product_id')
                ->unique()
                ->sort()
                ->values()
                ->all();

            // Lock rows in ascending ID order to avoid concurrent checkout deadlocks.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderItemsPayload = [];
            $totalPrice = 0;

            foreach ($requestedItems as $requested) {
                $productId = (int) $requested['product_id'];
                $quantity = (int) $requested['quantity'];

                if ($quantity < 1) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Jumlah pembelian minimal 1 unit.',
                    ]);
                }

                $product = $products->get($productId);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'product' => 'Produk yang dipilih tidak tersedia.',
                    ]);
                }

                if ($product->status !== Product::STATUS_ACTIVE) {
                    throw ValidationException::withMessages([
                        'product' => 'Produk "'.$product->name.'" sedang tidak aktif dan tidak dapat dibeli.',
                    ]);
                }

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'stock' => 'Stok produk "'.$product->name.'" tidak mencukupi (tersisa '.$product->stock.').',
                    ]);
                }

                // Always read authoritative price from the database, never from client input.
                $unitPrice = (float) $product->price;
                $subtotal = round($unitPrice * $quantity, 2);
                $totalPrice = round($totalPrice + $subtotal, 2);

                $orderItemsPayload[] = [
                    'product' => $product,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => $this->generateUniqueOrderNumber(),
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'shipping_address' => $data['shipping_address'],
                'total_price' => $totalPrice,
                'payment_method' => $data['payment_method'],
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
                'order_status' => Order::STATUS_PENDING,
                'stock_restored' => false,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($orderItemsPayload as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product_id'],
                    'product_name' => $line['product_name'],
                    'product_price' => $line['product_price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('stock', $line['quantity']);
            }

            if ($cart) {
                $cart->items()->delete();
            }

            return $order->load('items');
        });
    }

    private function generateUniqueOrderNumber(): string
    {
        do {
            $candidate = 'BN-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::where('order_number', $candidate)->exists());

        return $candidate;
    }
}
