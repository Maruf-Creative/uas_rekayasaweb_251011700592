<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(array $overrides = []): Product
    {
        $category = Category::firstOrCreate(
            ['slug' => 'kemeja-batik'],
            ['name' => 'Kemeja Batik']
        );

        return Product::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Kemeja Batik Uji',
            'slug' => 'kemeja-batik-uji-'.uniqid(),
            'sku' => 'SKU-'.uniqid(),
            'description' => 'Produk pengujian.',
            'price' => 250000,
            'stock' => 10,
            'size' => 'L',
            'status' => Product::STATUS_ACTIVE,
        ], $overrides));
    }

    public function test_checkout_succeeds_decrements_stock_and_empties_cart(): void
    {
        $customer = User::factory()->create();
        $product = $this->createProduct(['price' => 300000, 'stock' => 10]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $response = $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Siti Rahmawati',
            'recipient_phone' => '081234567890',
            'shipping_address' => 'Jl. Malioboro No. 10, Yogyakarta',
            'payment_method' => Order::PAYMENT_BANK_TRANSFER,
            'total_price' => 1000, // tampered client input must be ignored
            'notes' => 'Kirim segera',
        ]);

        $order = Order::where('user_id', $customer->id)->firstOrFail();
        $response->assertRedirect(route('customer.orders.show', $order));

        $this->assertEquals(900000.0, (float) $order->total_price);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(0, $cart->items()->count());
    }

    public function test_checkout_fails_when_stock_is_insufficient_and_rolls_back(): void
    {
        $customer = User::factory()->create();
        $productA = $this->createProduct(['name' => 'Batik A', 'price' => 200000, 'stock' => 5]);
        $productB = $this->createProduct(['name' => 'Batik B', 'price' => 150000, 'stock' => 1]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $productA->id, 'quantity' => 2]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $productB->id, 'quantity' => 4]);

        $response = $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Budi',
            'recipient_phone' => '081200000000',
            'shipping_address' => 'Jl. Diponegoro No. 2',
            'payment_method' => Order::PAYMENT_COD,
        ]);

        $response->assertSessionHasErrors('stock');
        $this->assertSame(0, Order::count());
        // Rollback guarantees productA stock was NOT decremented either.
        $this->assertSame(5, $productA->fresh()->stock);
        $this->assertSame(1, $productB->fresh()->stock);
    }

    public function test_inactive_product_cannot_be_added_to_cart_or_checked_out(): void
    {
        $customer = User::factory()->create();
        $inactive = $this->createProduct(['status' => Product::STATUS_INACTIVE, 'stock' => 5]);

        $cartResp = $this->actingAs($customer)->post('/keranjang', [
            'product_id' => $inactive->id,
            'quantity' => 1,
        ]);
        $cartResp->assertSessionHas('error');
        $this->assertSame(0, CartItem::count());

        // Even if directly present in cart, checkout rejects inactive products.
        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $inactive->id, 'quantity' => 1]);

        $checkoutResp = $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => 'Budi',
            'recipient_phone' => '081200000000',
            'shipping_address' => 'Jl. Diponegoro No. 2',
            'payment_method' => Order::PAYMENT_COD,
        ]);

        $checkoutResp->assertSessionHasErrors('product');
        $this->assertSame(0, Order::count());
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $order = Order::create([
            'user_id' => $owner->id,
            'order_number' => 'BN-PRIV-001',
            'recipient_name' => $owner->name,
            'recipient_phone' => '0811111111',
            'shipping_address' => 'Jl. Rahasia No. 1',
            'total_price' => 300000,
            'payment_method' => Order::PAYMENT_BANK_TRANSFER,
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
            'order_status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($other)
            ->get(route('customer.orders.show', $order))
            ->assertStatus(403);
    }

    public function test_admin_cancelling_order_restores_stock_only_once(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $product = $this->createProduct(['price' => 400000, 'stock' => 10]);

        $cart = Cart::create(['user_id' => $customer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 3]);

        $this->actingAs($customer)->post('/checkout', [
            'recipient_name' => $customer->name,
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Kenanga',
            'payment_method' => Order::PAYMENT_COD,
        ]);

        $this->assertSame(7, $product->fresh()->stock);
        $order = Order::firstOrFail();

        // First cancellation restores 3 units -> 10.
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'order_status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_STATUS_FAILED,
        ])->assertSessionHas('success');

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertTrue($order->fresh()->stock_restored);

        // Second cancellation submission must NOT restore stock again.
        $this->actingAs($admin)->patch(route('admin.orders.status', $order), [
            'order_status' => Order::STATUS_CANCELLED,
            'payment_status' => Order::PAYMENT_STATUS_FAILED,
        ]);

        $this->assertSame(10, $product->fresh()->stock);
    }
}
