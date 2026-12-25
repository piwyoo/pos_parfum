<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProdukBestSellerSeeder extends Seeder
{
    public function run(): void
    {
        $aromas = ['Soft','Jlo Style','Taylor Sweet','Scandalus','Angel Nova','Bacarat','Anasui Dream','Black Opium','Burbery Goddes','Scarlet','Memo Paris Marua','Prada Pradox','Vs Bomsell','Diamont','Gucci Flora','Avril','Candy Crush','Madawi'];
        $images = [
            'images/botol/bola-silver-30.jpg',
            'images/botol/frosted-hitam-30.jpg',
            'images/botol/chloe-putih-30.jpg',
            'images/botol/casa-hitam-30.jpg',
            'images/botol/adg-silver-30.jpg',
        ];

        foreach ($aromas as $i => $name) {
            Product::updateOrCreate(
                ['name' => 'Parfum '.$name.' 30 ml'],
                [
                    'description' => 'Parfum jadi aroma '.$name.', botol 30 ml. Bibit 15 ml + campuran gratis 15 ml.',
                    'price' => 35000,
                    'stock' => 100,
                    'image' => $images[$i % count($images)],
                ]
            );
        }
    }
}
