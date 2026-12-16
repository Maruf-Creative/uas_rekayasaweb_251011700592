<?php

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CheckoutServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_service_computes_authoritative_server_prices(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Batik Couple', 'slug' => 'batik-couple']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Set Couple Sido Mukti',
            'slug' => 'set-couple-sido-mukti',
            'sku' => 'BN-UNIT-1',
            'description' => 'Couple batik.',
            'price' => 750000,
            'stock' => 5,
            'size' => 'M/S',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $service = app(CheckoutService::class);
        $order = $service->checkoutWithItems($user, [
            ['product_id' => $product->id, 'quantity' => 2],
        ], [
            'recipient_name' => 'Ani',
            'recipient_phone' => '0812345678',
            'shipping_address' => 'Jl. Sudirman 1',
            'payment_method' => Order::PAYMENT_COD,
        ]);

        $this->assertEquals(1500000.0, (float) $order->total_price);
        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_checkout_service_rejects_invalid_order_status_transition(): void
    {
        $user = User::factory()->create();
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'BN-UNIT-TRANS-1',
            'recipient_name' => 'Ani',
            'recipient_phone' => '0812345678',
            'shipping_address' => 'Jl. Sudirman 1',
            'total_price' => 500000,
            'payment_method' => Order::PAYMENT_BANK_TRANSFER,
            'payment_status' => Order::PAYMENT_STATUS_PAID,
            'order_status' => Order::STATUS_COMPLETED,
        ]);

        $this->expectException(ValidationException::class);

        app(CheckoutService::class)->updateOrderStatus($order, Order::STATUS_CANCELLED);
    }
}
