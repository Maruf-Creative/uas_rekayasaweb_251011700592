<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_create_view_update_and_delete_category(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Batik Pekalongan',
            'description' => 'Koleksi motif pesisir Pekalongan.',
        ])->assertRedirect('/admin/categories');

        $category = Category::where('slug', 'batik-pekalongan')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/categories?q=Pekalongan')
            ->assertStatus(200)
            ->assertSee('Batik Pekalongan');

        $this->actingAs($admin)
            ->get("/admin/categories/{$category->id}")
            ->assertStatus(200)
            ->assertSee('Batik Pekalongan');

        $this->actingAs($admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Batik Pesisir',
            'description' => 'Deskripsi diperbarui.',
        ])->assertRedirect('/admin/categories');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Batik Pesisir',
            'slug' => 'batik-pesisir',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/categories/{$category->id}")
            ->assertRedirect('/admin/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Kemeja Batik', 'slug' => 'kemeja-batik']);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Kemeja Uji',
            'slug' => 'kemeja-uji',
            'sku' => 'SKU-CAT-1',
            'description' => 'Deskripsi uji.',
            'price' => 200000,
            'stock' => 5,
            'size' => 'M',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete("/admin/categories/{$category->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
