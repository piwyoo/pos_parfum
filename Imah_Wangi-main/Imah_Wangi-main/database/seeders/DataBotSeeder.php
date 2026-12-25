<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aroma;
use App\Models\BottleSize;

class DataBotSeeder extends Seeder
{
    public function run(): void
    {
        Aroma::whereIn('category', ['top', 'middle', 'base'])->delete();

        $data = [
            'Parfum Cowo' => [
                'Adidas Sport',
                'Cuddle',
                'Bulgari Extrem',
                'Axe Alaska',
                'Raffi Ahmad',
                'Bulgarı Aqua Marin',
                'Polo Sport',
                'Sulthon',
                'Bulgarı Aqua',
                'Zara Black Silver',
                'Cool Water',
                'Tommy Hilfiger Men',
                'P. Hilton',
                'Dior',
                'Aig Blue',
                'Casabalanca',
                'Aqua Marin',
                'Pacoraban One Milion',
                'Aig Black',
                'Black Musk',
                'Gacy Rush',
                'Sexy Man',
                'Gatsby',
                'Hugo Boss',
                'Chanel Coco',
                'Aquatık',
                'David Of Game',
                '212 Man',
                'Noah',
                'Dunhil Blue',
                'Daisy Marc Jacolo',
                'Paco Infiktus',
                'Kenzo Bali',
                'White Citrus',
            ],
            'Parfum Cewe' => [
                'Adele',
                'Black Pink',
                'Instagram',
                'Celine Dion',
                'Elisabet',
                'Sugus Pink',
                'Via Valen',
                'Syahrini',
                'Jesika Parker',
                'Victoria Scandal',
                'Nina Rici',
                'Isey Miyake',
                'Ola Ramlan',
                'Roman Wish',
                'Selena Gomez',
                'White Sakura.',
                'Escada Slow Melone',
                'Nagita',
                'Romantik',
                'Ysl Libre',
                'Pink Chifon',
                'Escada Magnetik',
                'Butter Fly',
                'Sarah',
                'Jasmin',
                'Inderent Chery',
                'Zara Orchid',
                'Mio Fantaris',
                'Juliet',
                'Chanel',
                'Beneton Pink',
                'Zara Gardenia',
                'Anabella',
                'Agnes Mo',
                'Lovely',
                'Sabaya',
                'Victoria Secreet',
                'Love By Riana',
                'Merli Maliora',
                'Baby Bery',
                'Alexandria',
                'Teddy Bear',
                'Ayu Ting-Ting',
                'Escada Chery',
                'Paris Cewek',
                'Avril Rose',
                'Makarizo',
                'Khayali Dejavu',
            ],
            'Best Seller' => [
                'Soft',
                'Jlo Style',
                'Taylor Sweet',
                'Scandalus',
                'Angel Nova',
                'Bacarat',
                'Anasui Dream',
                'Black Opium',
                'Burbery Goddes',
                'Scarlet',
                'Memo Paris Marua',
                'Prada Pradox',
                'Vs Bomsell',
                'Diamont',
                'Gucci Flora',
                'Avril',
                'Candy Crush',
                'Madawi',
            ],
            'Sabun' => [
                'Switsal',
                'Lux',
                'Cusson',
            ],
            'Vintage' => [
                'Bulgari Rose',
                'Malaikat Subuh',
                '1000 Bunga',
                'Bungan Tanjung',
                'Kasturi Kijang',
                'M . Javaron',
            ],
            'Aneka Rasa' => [
                'Buble Gum',
                'Vanila. Bodys',
                'Melati',
                'Melon',
                'Cockis And Cream',
                'Coklat Manis',
                'Lechy',
                'Apel',
                'Teh Keraton',
                'Manggo Lime',
                'Strawberry',
                'Coffe Bali',
                'Capucino',
                'Khayali Sweet Banana',
                'Tuty Fruty',
                'Roti Boy',
                'Vanila Ice',
            ],
            'Arab' => [
                'Raudhoh',
                'Hajar Aswad',
                'Bukiyah Oud',
                'Bakarat Oud',
            ],
            'Artis' => [
                'Raffi Ahmad',
                'Noah',
                'Black Pink',
                'Via Valen',
                'Syahrini',
                'Jesika Parker',
                'Nina Rici',
                'Selena Gomez',
                'Nagita',
                'Juliet',
                'Agnes Mo',
                'Ayu Ting Ting',
            ],
        ];

        foreach ($data as $category => $names) {
            foreach ($names as $name) {
                Aroma::updateOrCreate(
                    ['name' => $name, 'category' => $category],
                    ['description' => 'Aroma '.$category, 'price' => 0]
                );
            }
        }

        $bottles = [
            ['size_ml' => 15, 'base_price' => 4000], // Botol HM 15ml
            ['size_ml' => 20, 'base_price' => 4000], // Botol casa 20ml, Botol catur 20ml
            ['size_ml' => 30, 'base_price' => 5000], // Botol casa 30ml, Botol catur 30ml, Botol adg 30ml, Botol chanel 30ml, Botol jo Malone 30ml, Botol Chloe 30ml, Botol byredo 30ml, Botol Lacoste 30ml, Botol lelabo 30ml
            ['size_ml' => 35, 'base_price' => 5000], // Botol chanel hitam 35ml
            ['size_ml' => 50, 'base_price' => 10000], // Botol chloe 50ml, Botol pot Trans 50ml, Botol bintik segitiga 50ml
            ['size_ml' => 100, 'base_price' => 15000], // Botol bintik kotak 100ml
        ];
        foreach ($bottles as $bottle) {
            BottleSize::updateOrCreate(['size_ml' => $bottle['size_ml']], $bottle);
        }
    }
}
