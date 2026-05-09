<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        $birthday = \App\Models\Category::where('name', 'Birthday')->first()->id ?? 1;
        $anniversary = \App\Models\Category::where('name', 'Anniversary')->first()->id ?? 2;
        $flowers = \App\Models\Category::where('name', 'Flowers')->first()->id ?? 3;
        $customized = \App\Models\Category::where('name', 'Customized')->first()->id ?? 4;
        $softToys = \App\Models\Category::where('name', 'Soft Toys')->first()->id ?? 5;

        $products = [
            [
                'name' => 'Birthday Gift Box',
                'description' => 'Assorted chocolates, candle, and greeting card in a premium package.',
                'price' => 29.99,
                'stock' => 50,
                'category_id' => $birthday,
                'image' => 'products/birthday_gift_box_1777992857082.png',
            ],
            [
                'name' => 'Rose Bouquet',
                'description' => 'Fresh red and pink roses bouquet for special occasions.',
                'price' => 19.99,
                'stock' => 30,
                'category_id' => $flowers,
                'image' => 'products/rose_bouquet_1777992869686.png',
            ],
            [
                'name' => 'Personalized Mug',
                'description' => 'Custom name printed ceramic mug, beautifully crafted.',
                'price' => 12.50,
                'stock' => 100,
                'category_id' => $customized,
                'image' => 'products/personalized_mug_1777992884991.png',
            ],
            [
                'name' => 'Teddy Bear',
                'description' => 'Soft plush teddy bear (medium size) with a cute red bow.',
                'price' => 15.00,
                'stock' => 40,
                'category_id' => $softToys,
                'image' => 'products/teddy_bear_1777992900077.png',
            ],
            [
                'name' => 'Anniversary Gift Hamper',
                'description' => 'Premium wicker basket with snacks, chocolates, and a keepsake.',
                'price' => 39.99,
                'stock' => 25,
                'category_id' => $anniversary,
                'image' => 'products/anniversary_hamper_1777992917319.png',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}

