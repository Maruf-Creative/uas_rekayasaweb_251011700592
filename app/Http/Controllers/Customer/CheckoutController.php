<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Order;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = Cart::with(['items.product'])->where('user_id', $user->id)->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong. Silakan pilih produk terlebih dahulu.');
        }

        $items = $cart->items->filter(fn ($item) => $item->product !== null);
        $total = $items->sum(fn ($item) => (float) $item->product->price * $item->quantity);
        $paymentMethods = Order::PAYMENT_METHODS;

        return view('checkout.index', compact('user', 'items', 'total', 'paymentMethods'));
    }

    public function store(CheckoutRequest $request, CheckoutService $checkoutService): RedirectResponse
    {
        try {
            $order = $checkoutService->checkout($request->user(), $request->validated());
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        }

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Pesanan '.$order->order_number.' berhasil dibuat.');
    }
}
