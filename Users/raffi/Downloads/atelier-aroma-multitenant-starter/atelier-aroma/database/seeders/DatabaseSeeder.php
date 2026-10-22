<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User Admin
        User::create([
            'name'     => 'Admin Atelier',
            'email'    => 'admin@pos.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Kategori Parfum
        $edp     = Category::create(['name' => 'Eau de Parfum']);
        $extrait = Category::create(['name' => 'Extrait de Parfum']);
        $mist    = Category::create(['name' => 'Body & Hair Mist']);

        // 3. Produk Dummy Atelier Aroma
        Product::create([
            'id_kategori' => $edp->id,
            'name'        => 'Rose Velours',
            'size'        => '50 ml',
            'price'       => 385000,
            'stock'       => 20,
            'is_active'   => true,
        ]);

        Product::create([
            'id_kategori' => $edp->id,
            'name'        => 'Golden Amber',
            'size'        => '100 ml',
            'price'       => 550000,
            'stock'       => 15,
            'is_active'   => true,
        ]);

        Product::create([
            'id_kategori' => $extrait->id,
            'name'        => 'Oud Royal',
            'size'        => '30 ml',
            'price'       => 750000,
            'stock'       => 8,
            'is_active'   => true,
        ]);

        Product::create([
            'id_kategori' => $extrait->id,
            'name'        => 'Saffron Night',
            'size'        => '50 ml',
            'price'       => 890000,
            'stock'       => 12,
            'is_active'   => true,
        ]);

        Product::create([
            'id_kategori' => $mist->id,
            'name'        => 'Vanilla Silk',
            'size'        => '100 ml',
            'price'       => 220000,
            'stock'       => 30,
            'is_active'   => true,
        ]);

        Product::create([
            'id_kategori' => $mist->id,
            'name'        => 'Ocean Breeze',
            'size'        => '100 ml',
            'price'       => 195000,
            'stock'       => 25,
            'is_active'   => true,
        ]);
    }
}