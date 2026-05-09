<?php

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\File;

$brainDir = 'C:\Users\hp\.gemini\antigravity\brain\2f4aca9d-da4d-4bb5-8d9e-7fae5c90e6af';
$publicDir = storage_path('app/public/products');

if (!File::exists($publicDir)) {
    File::makeDirectory($publicDir, 0755, true);
}

$categories = [
    'Birthday' => Category::where('name', 'Birthday')->first()->id ?? 1,
    'Anniversary' => Category::where('name', 'Anniversary')->first()->id ?? 2,
    'Flowers' => Category::where('name', 'Flowers')->first()->id ?? 3,
    'Customized' => Category::where('name', 'Customized')->first()->id ?? 4,
    'Soft Toys' => Category::where('name', 'Soft Toys')->first()->id ?? 5,
];

$products = [
    [
        'name' => 'Customized Photo Frame',
        'description' => 'A beautiful, premium customized wooden photo frame to preserve your special memories.',
        'price' => 24.99,
        'stock' => 60,
        'category_id' => $categories['Customized'],
        'image_file' => 'customized_photo_frame_1778005019297.png',
    ],
    [
        'name' => 'Luxury Perfume Set',
        'description' => 'A luxurious perfume gift set containing two elegant fragrances. The perfect gift for him or her.',
        'price' => 89.99,
        'stock' => 15,
        'category_id' => $categories['Anniversary'],
        'image_file' => 'luxury_perfume_set_1778005035514.png',
    ],
    [
        'name' => 'Orchid Plant Pot',
        'description' => 'A stunning purple orchid plant in a sleek, modern white ceramic pot. Brings life to any room.',
        'price' => 34.50,
        'stock' => 25,
        'category_id' => $categories['Flowers'],
        'image_file' => 'orchid_plant_pot_1778005052432.png',
    ],
    [
        'name' => 'Giant Panda Plush',
        'description' => 'A cute, giant panda plush toy. Extremely soft, huggable, and perfect for all ages.',
        'price' => 45.00,
        'stock' => 20,
        'category_id' => $categories['Soft Toys'],
        'image_file' => 'giant_panda_plush_1778005067054.png',
    ],
    [
        'name' => 'Gourmet Snack Basket',
        'description' => 'A premium gourmet gift basket filled with artisan cheeses, crackers, and imported chocolates.',
        'price' => 55.00,
        'stock' => 30,
        'category_id' => $categories['Birthday'],
        'image_file' => 'gourmet_snack_basket_1778005086009.png',
    ],
    [
        'name' => 'Engraved Gold Pen',
        'description' => 'An elegant, luxurious gold-plated fountain pen resting in a premium velvet-lined gift box.',
        'price' => 65.99,
        'stock' => 40,
        'category_id' => $categories['Customized'],
        'image_file' => 'engraved_gold_pen_1778005101472.png',
    ],
    [
        'name' => 'Chocolate Truffle Box',
        'description' => 'A luxurious box of artisan chocolate truffles, beautifully crafted and decadently rich.',
        'price' => 28.50,
        'stock' => 50,
        'category_id' => $categories['Birthday'],
        'image_file' => 'chocolate_truffle_box_1778005119397.png',
    ],
];

foreach ($products as $p) {
    $srcPath = $brainDir . '\\' . $p['image_file'];
    $destFile = $p['image_file'];
    $destPath = $publicDir . '/' . $destFile;

    if (File::exists($srcPath)) {
        File::copy($srcPath, $destPath);
    } else {
        echo "Source file missing: $srcPath\n";
    }

    Product::updateOrCreate(
        ['name' => $p['name']],
        [
            'description' => $p['description'],
            'price' => $p['price'],
            'stock' => $p['stock'],
            'category_id' => $p['category_id'],
            'image' => 'products/' . $destFile,
        ]
    );
}

echo "7 products added successfully!\n";
