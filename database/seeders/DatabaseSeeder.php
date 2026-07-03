<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user demo
        $user = User::create([
            'name'     => 'Admin Inventaris',
            'email'    => 'admin@inventaris.com',
            'password' => Hash::make('password123'),
        ]);

        // Buat kategori
        $elektronik = Category::create([
            'name'        => 'Elektronik',
            'description' => 'Perangkat elektronik dan gadget',
            'user_id'     => $user->id,
        ]);

        $alat_tulis = Category::create([
            'name'        => 'Alat Tulis',
            'description' => 'Perlengkapan kantor dan alat tulis',
            'user_id'     => $user->id,
        ]);

        $makanan = Category::create([
            'name'        => 'Makanan & Minuman',
            'description' => 'Produk makanan dan minuman',
            'user_id'     => $user->id,
        ]);

        // Buat produk
        $products = [
            [
                'name'        => 'Laptop ASUS VivoBook',
                'description' => 'Laptop untuk keperluan kantor',
                'price'       => 7500000,
                'stock'       => 5,
                'unit'        => 'unit',
                'category_id' => $elektronik->id,
            ],
            [
                'name'        => 'Mouse Wireless Logitech',
                'description' => 'Mouse wireless ergonomis',
                'price'       => 250000,
                'stock'       => 20,
                'unit'        => 'pcs',
                'category_id' => $elektronik->id,
            ],
            [
                'name'        => 'Pulpen Pilot G-Tech',
                'description' => 'Pulpen gel berkualitas tinggi',
                'price'       => 15000,
                'stock'       => 100,
                'unit'        => 'pcs',
                'category_id' => $alat_tulis->id,
            ],
            [
                'name'        => 'Buku Tulis A4',
                'description' => 'Buku tulis 100 halaman',
                'price'       => 12000,
                'stock'       => 50,
                'unit'        => 'buah',
                'category_id' => $alat_tulis->id,
            ],
            [
                'name'        => 'Air Mineral Aqua 1.5L',
                'description' => 'Air mineral dalam kemasan',
                'price'       => 5000,
                'stock'       => 200,
                'unit'        => 'botol',
                'category_id' => $makanan->id,
            ],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, ['user_id' => $user->id]));
        }
    }
}
