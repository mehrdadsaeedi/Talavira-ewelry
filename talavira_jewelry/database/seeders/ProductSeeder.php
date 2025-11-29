<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'النگو طلا مصری',
                'description' => 'النگو طلا مصری با طراحی زیبا و منحصر به فرد، مناسب برای استفاده روزمره و مجالس.',
                'price' => 48040000,
                'image' => 'p01.webp', // فقط نام فایل
                'rating' => 4,
                'stock' => 10,
            ],
            [
                'name' => 'گردنبند طلا زنجیری لینک',
                'description' => 'گردنبند طلا زنجیری لینک با طول حدود 47 سانتی متر، طراحی مدرن و شیک.',
                'price' => 76321000,
                'image' => 'p02.webp', // فقط نام فایل
                'rating' => 4,
                'stock' => 8,
            ],
            [
                'name' => 'انگشتر طلا رز تک نگین سفید',
                'description' => 'انگشتر طلا رز تک نگین سفید با ارتفاع حدود 0.9 سانتی متر، طراحی خاص و زیبا.',
                'price' => 10964000,
                'image' => 'p03.webp', // فقط نام فایل
                'rating' => 5,
                'stock' => 15,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
