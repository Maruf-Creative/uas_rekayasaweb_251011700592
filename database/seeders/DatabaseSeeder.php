<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@batiknusantara.id'],
            [
                'name' => 'Raden Mas Aditya',
                'password' => Hash::make('password123'),
                'phone' => '081234567890',
                'address' => 'Jl. Kraton Lor No. 18, Surakarta, Jawa Tengah',
                'email_verified_at' => now(),
            ]
        );
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        $customer1 = User::updateOrCreate(
            ['email' => 'pelanggan@batiknusantara.id'],
            [
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password123'),
                'phone' => '081298765432',
                'address' => 'Jl. Malioboro No. 45, Yogyakarta',
                'email_verified_at' => now(),
            ]
        );
        $customer1->role = User::ROLE_CUSTOMER;
        $customer1->save();

        $customer2 = User::updateOrCreate(
            ['email' => 'budi.santoso@example.id'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'phone' => '081355554433',
                'address' => 'Jl. Diponegoro No. 102, Bandung, Jawa Barat',
                'email_verified_at' => now(),
            ]
        );
        $customer2->role = User::ROLE_CUSTOMER;
        $customer2->save();

        $categoriesData = [
            [
                'name' => 'Kemeja Batik Pria',
                'slug' => 'kemeja-batik-pria',
                'description' => 'Koleksi kemeja batik katun primisima berlapis furing lembut untuk acara formal dan kasual.',
            ],
            [
                'name' => 'Dress Batik Wanita',
                'slug' => 'dress-batik-wanita',
                'description' => 'Potongan dress modern dengan motif batik klasik Solo, Pekalongan, dan Yogyakarta.',
            ],
            [
                'name' => 'Batik Couple',
                'slug' => 'batik-couple',
                'description' => 'Pasangan serasi kemeja pria dan busana wanita bermotif senada untuk acara istimewa.',
            ],
            [
                'name' => 'Outer Batik',
                'slug' => 'outer-batik',
                'description' => 'Luaran kimono dan blazer batik ringan yang mudah dipadukan dengan busana harian.',
            ],
            [
                'name' => 'Kain Batik',
                'slug' => 'kain-batik',
                'description' => 'Lembaran kain batik tulis dan cap asli dari perajin Solo dan Pekalongan.',
            ],
            [
                'name' => 'Aksesoris Batik',
                'slug' => 'aksesoris-batik',
                'description' => 'Selendang, syal sutera, dan pelengkap busana bernuansa motif tradisional Nusantara.',
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $productsData = [
            [
                'category_slug' => 'kemeja-batik-pria',
                'name' => 'Kemeja Batik Parang Sogan Lengan Panjang',
                'slug' => 'kemeja-batik-parang-sogan-lengan-panjang',
                'sku' => 'BN-KMP-001',
                'description' => 'Kemeja batik pria motif Parang Sogan khas keraton dengan bahan katun primisima 40s dan furing hero yang menyerap keringat.',
                'price' => 385000,
                'stock' => 24,
                'size' => 'M, L, XL',
                'image' => 'products/kemeja-parang-sogan.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'kemeja-batik-pria',
                'name' => 'Kemeja Batik Mega Mendung Sogan Pendek',
                'slug' => 'kemeja-batik-mega-mendung-sogan-pendek',
                'sku' => 'BN-KMP-002',
                'description' => 'Kemeja lengan pendek potongan slim fit dengan interpretasi motif Mega Mendung bernuansa cokelat sogan dan krem.',
                'price' => 315000,
                'stock' => 18,
                'size' => 'S, M, L, XL',
                'image' => 'products/kemeja-mega-mendung.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'dress-batik-wanita',
                'name' => 'Dress Batik Sekar Jagad Midi',
                'slug' => 'dress-batik-sekar-jagad-midi',
                'sku' => 'BN-DRW-001',
                'description' => 'Midi dress A-line bermotif Sekar Jagad yang memadukan ragam flora klasik dengan potongan kerah sabrina modern dan ritsleting belakang.',
                'price' => 465000,
                'stock' => 15,
                'size' => 'S, M, L',
                'image' => 'products/dress-sekar-jagad.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'batik-couple',
                'name' => 'Set Batik Couple Sido Mukti',
                'slug' => 'set-batik-couple-sido-mukti',
                'sku' => 'BN-CPL-001',
                'description' => 'Satu set busana pasangan motif Sido Mukti melambangkan kemakmuran. Terdiri dari kemeja lengan panjang pria dan dress wanita.',
                'price' => 780000,
                'stock' => 10,
                'size' => 'M/S, L/M, XL/L',
                'image' => 'products/couple-sido-mukti.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'outer-batik',
                'name' => 'Outer Kimono Batik Truntum',
                'slug' => 'outer-kimono-batik-truntum',
                'sku' => 'BN-OUT-001',
                'description' => 'Luaran kimono tanpa kancing bermotif Truntum khas Solo. Ringan dan rapi dipadukan dengan kemeja polos atau gaun.',
                'price' => 345000,
                'stock' => 3,
                'size' => 'All Size',
                'image' => 'products/outer-truntum.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'kain-batik',
                'name' => 'Kain Batik Tulis Tiga Negeri Sogan',
                'slug' => 'kain-batik-tulis-tiga-negeri-sogan',
                'sku' => 'BN-KIN-001',
                'description' => 'Lembaran kain batik tulis tangan ukuran 240 x 115 cm yang memadukan pewarnaan sogan Solo, biru indigo Pekalongan, dan motif klasik Lasem pada katun primisima halus.',
                'price' => 890000,
                'stock' => 4,
                'size' => '240 x 115 cm',
                'image' => 'products/kain-tulis-solo.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'category_slug' => 'aksesoris-batik',
                'name' => 'Selendang Syal Batik Sutera Sogan',
                'slug' => 'selendang-syal-batik-sutera-sogan',
                'sku' => 'BN-AKS-001',
                'description' => 'Selendang syal berbahan campuran sutera dan katun halus ukuran 180 x 55 cm dengan tepi jahit tangan.',
                'price' => 215000,
                'stock' => 22,
                'size' => '180 x 55 cm',
                'image' => 'products/selendang-batik.jpg',
                'status' => Product::STATUS_ACTIVE,
            ],
        ];

        $products = [];
        foreach ($productsData as $item) {
            $category = $categories[$item['category_slug']];
            unset($item['category_slug']);
            $item['category_id'] = $category->id;

            $products[$item['sku']] = Product::withTrashed()->updateOrCreate(
                ['sku' => $item['sku']],
                $item
            );
            if ($products[$item['sku']]->trashed()) {
                $products[$item['sku']]->restore();
            }
        }

        // Seed realistic historical orders only if orders table is empty so repeat seeding stays idempotent.
        if (Order::count() === 0) {
            $order1 = Order::create([
                'user_id' => $customer1->id,
                'order_number' => 'BN-20261210-1001',
                'recipient_name' => $customer1->name,
                'recipient_phone' => $customer1->phone,
                'shipping_address' => $customer1->address,
                'total_price' => 850000,
                'payment_method' => Order::PAYMENT_BANK_TRANSFER,
                'payment_status' => Order::PAYMENT_STATUS_PAID,
                'order_status' => Order::STATUS_COMPLETED,
                'stock_restored' => false,
                'notes' => 'Mohon dipacking dengan kotak kado.',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(3),
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $products['BN-KMP-001']->id,
                'product_name' => $products['BN-KMP-001']->name,
                'product_price' => 385000,
                'quantity' => 1,
                'subtotal' => 385000,
            ]);
            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $products['BN-DRW-001']->id,
                'product_name' => $products['BN-DRW-001']->name,
                'product_price' => 465000,
                'quantity' => 1,
                'subtotal' => 465000,
            ]);

            $order2 = Order::create([
                'user_id' => $customer2->id,
                'order_number' => 'BN-20261213-1002',
                'recipient_name' => $customer2->name,
                'recipient_phone' => $customer2->phone,
                'shipping_address' => $customer2->address,
                'total_price' => 780000,
                'payment_method' => Order::PAYMENT_COD,
                'payment_status' => Order::PAYMENT_STATUS_PAID,
                'order_status' => Order::STATUS_SHIPPED,
                'stock_restored' => false,
                'notes' => null,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDay(),
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $products['BN-CPL-001']->id,
                'product_name' => $products['BN-CPL-001']->name,
                'product_price' => 780000,
                'quantity' => 1,
                'subtotal' => 780000,
            ]);

            $order3 = Order::create([
                'user_id' => $customer1->id,
                'order_number' => 'BN-20261215-1003',
                'recipient_name' => $customer1->name,
                'recipient_phone' => $customer1->phone,
                'shipping_address' => $customer1->address,
                'total_price' => 345000,
                'payment_method' => Order::PAYMENT_BANK_TRANSFER,
                'payment_status' => Order::PAYMENT_STATUS_PENDING,
                'order_status' => Order::STATUS_PROCESSING,
                'stock_restored' => false,
                'notes' => 'Kirim sebelum akhir pekan.',
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(4),
            ]);

            OrderItem::create([
                'order_id' => $order3->id,
                'product_id' => $products['BN-OUT-001']->id,
                'product_name' => $products['BN-OUT-001']->name,
                'product_price' => 345000,
                'quantity' => 1,
                'subtotal' => 345000,
            ]);

            $cart = Cart::firstOrCreate(['user_id' => $customer1->id]);
            CartItem::updateOrCreate(
                ['cart_id' => $cart->id, 'product_id' => $products['BN-AKS-001']->id],
                ['quantity' => 1]
            );
        }
    }
}
