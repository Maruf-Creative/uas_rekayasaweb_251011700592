<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_product_with_photo_lifecycle(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = Category::create([
            'name' => 'Kemeja Batik Pria',
            'slug' => 'kemeja-batik-pria',
        ]);

        $initialPhoto = UploadedFile::fake()->image('kemeja-awal.jpg', 600, 750);

        $createResponse = $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Kemeja Batik Parang Test',
            'sku' => 'BN-TST-001',
            'description' => 'Kemeja katun primisima motif Parang.',
            'price' => 350000,
            'stock' => 15,
            'size' => 'M, L',
            'status' => Product::STATUS_ACTIVE,
            'image' => $initialPhoto,
        ]);

        $createResponse->assertRedirect('/admin/products');
        $product = Product::where('sku', 'BN-TST-001')->firstOrFail();
        $firstImagePath = $product->image;
        $this->assertNotNull($firstImagePath);
        Storage::disk('public')->assertExists($firstImagePath);

        // Replace image on update and verify old file is removed automatically.
        $replacementPhoto = UploadedFile::fake()->image('kemeja-baru.png', 600, 750);
        $updateResponse = $this->actingAs($admin)->put("/admin/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Kemeja Batik Parang Revisi',
            'sku' => 'BN-TST-001',
            'description' => 'Deskripsi revisi.',
            'price' => 375000,
            'stock' => 20,
            'size' => 'M, L, XL',
            'status' => Product::STATUS_ACTIVE,
            'image' => $replacementPhoto,
        ]);

        $updateResponse->assertRedirect('/admin/products');
        $product->refresh();
        $this->assertSame('Kemeja Batik Parang Revisi', $product->name);
        $this->assertNotSame($firstImagePath, $product->image);
        Storage::disk('public')->assertMissing($firstImagePath);
        Storage::disk('public')->assertExists($product->image);

        // Delete product never ordered -> force deleted with file removed.
        $deleteResponse = $this->actingAs($admin)->delete("/admin/products/{$product->id}");
        $deleteResponse->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($product->image);
    }

    public function test_product_in_existing_order_is_soft_deleted_to_preserve_history(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->create();
        $category = Category::create(['name' => 'Dress Batik', 'slug' => 'dress-batik']);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Dress Sekar Jagad',
            'slug' => 'dress-sekar-jagad',
            'sku' => 'BN-ORD-001',
            'description' => 'Dress batik tulis.',
            'price' => 450000,
            'stock' => 5,
            'size' => 'M',
            'image' => 'products/dress-sekar-jagad.jpg',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'BN-20261215-TEST01',
            'recipient_name' => $customer->name,
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Solo',
            'total_price' => 450000,
            'payment_method' => Order::PAYMENT_COD,
            'payment_status' => Order::PAYMENT_STATUS_PENDING,
            'order_status' => Order::STATUS_PENDING,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'product_price' => $product->price,
            'quantity' => 1,
            'subtotal' => 450000,
        ]);

        $this->actingAs($admin)->delete("/admin/products/{$product->id}")
            ->assertRedirect('/admin/products');

        $this->assertSoftDeleted('products', ['id' => $product->id]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Dress Sekar Jagad',
        ]);
    }
}
