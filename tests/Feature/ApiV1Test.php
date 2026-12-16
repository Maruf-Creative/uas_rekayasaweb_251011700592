<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_api_can_list_and_filter_products_and_categories(): void
    {
        $cat1 = Category::create(['name' => 'Kemeja Batik', 'slug' => 'kemeja-batik']);
        $cat2 = Category::create(['name' => 'Dress Batik', 'slug' => 'dress-batik']);

        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Kemeja Parang',
            'slug' => 'kemeja-parang',
            'sku' => 'BN-API-1',
            'description' => 'Batik tulis.',
            'price' => 350000,
            'stock' => 10,
            'size' => 'L',
            'status' => Product::STATUS_ACTIVE,
        ]);

        Product::create([
            'category_id' => $cat2->id,
            'name' => 'Dress Nonaktif',
            'slug' => 'dress-nonaktif',
            'sku' => 'BN-API-2',
            'description' => 'Produk nonaktif.',
            'price' => 500000,
            'stock' => 5,
            'size' => 'M',
            'status' => Product::STATUS_INACTIVE,
        ]);

        $response = $this->getJson('/api/v1/products?search=Parang');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.sku', 'BN-API-1');

        $this->getJson('/api/v1/categories')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');
    }

    public function test_api_admin_product_endpoints_enforce_authorization(): void
    {
        $customer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Outer Batik', 'slug' => 'outer-batik']);

        // Unauthenticated -> 401
        $this->postJson('/api/v1/products', [])->assertStatus(401);

        // Customer -> 403
        Sanctum::actingAs($customer);
        $this->postJson('/api/v1/products', [
            'category_id' => $category->id,
            'name' => 'Outer Uji',
            'sku' => 'BN-OUT-99',
            'description' => 'Outer batik.',
            'price' => 250000,
            'stock' => 5,
            'size' => 'All Size',
        ])->assertStatus(403);

        // Admin -> 201 Created, 200 Updated, 200 Deleted
        Sanctum::actingAs($admin);
        $create = $this->postJson('/api/v1/products', [
            'category_id' => $category->id,
            'name' => 'Outer Uji',
            'sku' => 'BN-OUT-99',
            'description' => 'Outer batik.',
            'price' => 250000,
            'stock' => 5,
            'size' => 'All Size',
        ]);
        $create->assertStatus(201)->assertJsonPath('data.sku', 'BN-OUT-99');

        $productId = $create->json('data.id');
        $this->putJson("/api/v1/products/{$productId}", ['stock' => 12])
            ->assertStatus(200)
            ->assertJsonPath('data.stock', 12);

        $this->deleteJson("/api/v1/products/{$productId}")
            ->assertStatus(200);
    }

    public function test_api_checkout_and_order_ownership_isolation(): void
    {
        $customerA = User::factory()->create();
        $customerB = User::factory()->create();
        $category = Category::create(['name' => 'Kain Batik', 'slug' => 'kain-batik']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Kain Tulis Solo',
            'slug' => 'kain-tulis-solo',
            'sku' => 'BN-KIN-99',
            'description' => 'Kain batik tulis.',
            'price' => 800000,
            'stock' => 6,
            'size' => '240 x 115 cm',
            'status' => Product::STATUS_ACTIVE,
        ]);

        Sanctum::actingAs($customerA);
        $checkout = $this->postJson('/api/v1/checkout', [
            'recipient_name' => 'Siti',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Slamet Riyadi',
            'payment_method' => Order::PAYMENT_BANK_TRANSFER,
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2],
            ],
        ]);

        $checkout->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_price', 1600000);

        $this->assertSame(4, $product->fresh()->stock);

        $orderId = $checkout->json('data.id');

        Sanctum::actingAs($customerB);
        $this->getJson("/api/v1/orders/{$orderId}")->assertStatus(403);
        $this->getJson('/api/v1/orders')->assertStatus(200)->assertJsonCount(0, 'data.items');
    }
}
