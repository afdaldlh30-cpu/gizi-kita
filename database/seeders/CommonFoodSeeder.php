<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CommonFoodSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Daging dan Unggas (nama jenis + bagiannya)
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam goreng, bagian dada', 'calories' => 260, 'protein' => 27.0, 'carbohydrate' => 2.5, 'fat' => 15.0],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam goreng, bagian paha', 'calories' => 275, 'protein' => 23.0, 'carbohydrate' => 2.5, 'fat' => 18.5],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam goreng, bagian sayap', 'calories' => 290, 'protein' => 21.0, 'carbohydrate' => 3.0, 'fat' => 21.0],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam bakar, bagian dada', 'calories' => 195, 'protein' => 29.0, 'carbohydrate' => 2.0, 'fat' => 7.5],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam bakar, bagian paha', 'calories' => 215, 'protein' => 24.0, 'carbohydrate' => 2.5, 'fat' => 11.5],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam rebus, bagian dada', 'calories' => 165, 'protein' => 31.0, 'carbohydrate' => 0.0, 'fat' => 3.6],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam rebus, bagian paha', 'calories' => 185, 'protein' => 25.0, 'carbohydrate' => 0.0, 'fat' => 9.0],
            ['category' => 'Daging dan Unggas', 'name' => 'Ayam suwir, daging', 'calories' => 175, 'protein' => 28.0, 'carbohydrate' => 1.0, 'fat' => 6.0],
            ['category' => 'Daging dan Unggas', 'name' => 'Daging sapi, rendang', 'calories' => 193, 'protein' => 22.6, 'carbohydrate' => 7.8, 'fat' => 7.9],
            ['category' => 'Daging dan Unggas', 'name' => 'Daging sapi, semur', 'calories' => 180, 'protein' => 21.0, 'carbohydrate' => 6.5, 'fat' => 7.5],
            ['category' => 'Daging dan Unggas', 'name' => 'Bakso sapi, kuah', 'calories' => 145, 'protein' => 10.5, 'carbohydrate' => 12.0, 'fat' => 6.0],
            ['category' => 'Daging dan Unggas', 'name' => 'Sate ayam, daging', 'calories' => 225, 'protein' => 20.5, 'carbohydrate' => 8.0, 'fat' => 12.0],

            // Telur
            ['category' => 'Telur', 'name' => 'Telur ayam, rebus', 'calories' => 155, 'protein' => 12.6, 'carbohydrate' => 1.1, 'fat' => 10.6],
            ['category' => 'Telur', 'name' => 'Telur ayam, goreng mata sapi', 'calories' => 196, 'protein' => 13.6, 'carbohydrate' => 0.8, 'fat' => 15.0],
            ['category' => 'Telur', 'name' => 'Telur ayam, dadar', 'calories' => 185, 'protein' => 11.5, 'carbohydrate' => 2.0, 'fat' => 14.5],

            // Ikan, Kerang dan Udang
            ['category' => 'Ikan, Kerang dan Udang', 'name' => 'Ikan lele, goreng', 'calories' => 235, 'protein' => 18.0, 'carbohydrate' => 2.0, 'fat' => 17.0],
            ['category' => 'Ikan, Kerang dan Udang', 'name' => 'Ikan kembung, goreng', 'calories' => 215, 'protein' => 21.0, 'carbohydrate' => 1.5, 'fat' => 13.5],
            ['category' => 'Ikan, Kerang dan Udang', 'name' => 'Ikan tongkol, goreng', 'calories' => 205, 'protein' => 24.0, 'carbohydrate' => 1.0, 'fat' => 11.0],
            ['category' => 'Ikan, Kerang dan Udang', 'name' => 'Ikan nila, goreng', 'calories' => 200, 'protein' => 20.5, 'carbohydrate' => 1.5, 'fat' => 12.0],

            // Kacang, Biji dan Bean
            ['category' => 'Kacang, Biji dan Bean', 'name' => 'Tempe kedelai, goreng', 'calories' => 230, 'protein' => 18.0, 'carbohydrate' => 10.5, 'fat' => 13.5],
            ['category' => 'Kacang, Biji dan Bean', 'name' => 'Tempe kedelai, bacem', 'calories' => 210, 'protein' => 17.0, 'carbohydrate' => 16.0, 'fat' => 9.0],
            ['category' => 'Kacang, Biji dan Bean', 'name' => 'Tahu putih, kukus', 'calories' => 76, 'protein' => 8.1, 'carbohydrate' => 1.9, 'fat' => 4.8],

            // Serealia & Olahan Umum
            ['category' => 'Serealia', 'name' => 'Nasi putih', 'calories' => 130, 'protein' => 2.7, 'carbohydrate' => 28.2, 'fat' => 0.3],
            ['category' => 'Serealia', 'name' => 'Nasi merah', 'calories' => 111, 'protein' => 2.6, 'carbohydrate' => 23.0, 'fat' => 0.9],
            ['category' => 'Serealia', 'name' => 'Nasi goreng, biasa', 'calories' => 175, 'protein' => 5.5, 'carbohydrate' => 24.0, 'fat' => 6.2],
            ['category' => 'Serealia', 'name' => 'Bubur ayam', 'calories' => 95, 'protein' => 4.5, 'carbohydrate' => 14.0, 'fat' => 2.2],
            ['category' => 'Serealia', 'name' => 'Mie goreng, biasa', 'calories' => 190, 'protein' => 5.0, 'carbohydrate' => 27.0, 'fat' => 7.0],
            ['category' => 'Serealia', 'name' => 'Roti tawar, putih', 'calories' => 265, 'protein' => 8.8, 'carbohydrate' => 49.0, 'fat' => 3.2],

            // Sayur
            ['category' => 'Sayur', 'name' => 'Sayur bayam, bening', 'calories' => 25, 'protein' => 2.2, 'carbohydrate' => 3.8, 'fat' => 0.3],
            ['category' => 'Sayur', 'name' => 'Tumis kangkung', 'calories' => 65, 'protein' => 2.5, 'carbohydrate' => 5.2, 'fat' => 4.0],
            ['category' => 'Sayur', 'name' => 'Sayur sop, bening', 'calories' => 35, 'protein' => 1.5, 'carbohydrate' => 5.5, 'fat' => 0.8],
            ['category' => 'Sayur', 'name' => 'Gado-gado, bumbu kacang', 'calories' => 135, 'protein' => 6.2, 'carbohydrate' => 12.5, 'fat' => 7.0],

            // Minuman
            ['category' => 'Minuman', 'name' => 'Teh manis, hangat', 'calories' => 42, 'protein' => 0.0, 'carbohydrate' => 10.5, 'fat' => 0.0],
            ['category' => 'Minuman', 'name' => 'Kopi hitam, tanpa gula', 'calories' => 2, 'protein' => 0.1, 'carbohydrate' => 0.0, 'fat' => 0.0],
            ['category' => 'Minuman', 'name' => 'Air putih', 'calories' => 0, 'protein' => 0.0, 'carbohydrate' => 0.0, 'fat' => 0.0],
        ];

        $categoryCache = [];
        foreach ($items as $item) {
            $catName = $item['category'];
            if (! isset($categoryCache[$catName])) {
                $categoryCache[$catName] = FoodCategory::firstOrCreate(
                    ['slug' => Str::slug($catName)],
                    ['name' => $catName]
                )->id;
            }

            Food::updateOrCreate(
                ['name' => $item['name'], 'user_id' => null],
                [
                    'category_id' => $categoryCache[$catName],
                    'status' => 'approved',
                    'serving_size_g' => 100,
                    'calories' => $item['calories'],
                    'protein' => $item['protein'],
                    'carbohydrate' => $item['carbohydrate'],
                    'fat' => $item['fat'],
                ]
            );
        }
    }
}
