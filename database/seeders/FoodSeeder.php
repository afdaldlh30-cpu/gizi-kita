<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Karbohidrat',
            'Protein Hewani',
            'Protein Nabati',
            'Sayuran',
            'Buah-buahan',
        ];

        $categoryMap = [];
        foreach ($categories as $name) {
            $categoryMap[$name] = FoodCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $foods = [
            ['category' => 'Karbohidrat', 'name' => 'Nasi Putih', 'calories' => 130, 'protein' => 2.7, 'carbohydrate' => 28.2, 'fat' => 0.3],
            ['category' => 'Karbohidrat', 'name' => 'Nasi Merah', 'calories' => 111, 'protein' => 2.6, 'carbohydrate' => 23.0, 'fat' => 0.9],
            ['category' => 'Karbohidrat', 'name' => 'Ubi Jalar Kukus', 'calories' => 86, 'protein' => 1.6, 'carbohydrate' => 20.1, 'fat' => 0.1],
            ['category' => 'Karbohidrat', 'name' => 'Oatmeal Kering', 'calories' => 389, 'protein' => 16.9, 'carbohydrate' => 66.3, 'fat' => 6.9],
            ['category' => 'Protein Hewani', 'name' => 'Dada Ayam Panggang (Tanpa Kulit)', 'calories' => 165, 'protein' => 31.0, 'carbohydrate' => 0.0, 'fat' => 3.6],
            ['category' => 'Protein Hewani', 'name' => 'Telur Ayam Rebus', 'calories' => 155, 'protein' => 12.6, 'carbohydrate' => 1.1, 'fat' => 10.6],
            ['category' => 'Protein Hewani', 'name' => 'Ikan Kembung', 'calories' => 167, 'protein' => 21.3, 'carbohydrate' => 0.0, 'fat' => 8.5],
            ['category' => 'Protein Nabati', 'name' => 'Tempe Kedelai', 'calories' => 193, 'protein' => 19.0, 'carbohydrate' => 9.4, 'fat' => 10.8],
            ['category' => 'Protein Nabati', 'name' => 'Tahu Putih', 'calories' => 76, 'protein' => 8.1, 'carbohydrate' => 1.9, 'fat' => 4.8],
            ['category' => 'Sayuran', 'name' => 'Bayam Rebus', 'calories' => 23, 'protein' => 2.9, 'carbohydrate' => 3.6, 'fat' => 0.4],
            ['category' => 'Sayuran', 'name' => 'Brokoli Kukus', 'calories' => 35, 'protein' => 2.4, 'carbohydrate' => 7.2, 'fat' => 0.4],
            ['category' => 'Buah-buahan', 'name' => 'Pisang Ambon', 'calories' => 99, 'protein' => 1.2, 'carbohydrate' => 25.8, 'fat' => 0.2],
            ['category' => 'Buah-buahan', 'name' => 'Pepaya', 'calories' => 43, 'protein' => 0.5, 'carbohydrate' => 10.8, 'fat' => 0.3],
            ['category' => 'Buah-buahan', 'name' => 'Alpukat', 'calories' => 160, 'protein' => 2.0, 'carbohydrate' => 8.5, 'fat' => 14.7],
        ];

        foreach ($foods as $food) {
            Food::updateOrCreate(
                ['name' => $food['name']],
                [
                    'category_id' => $categoryMap[$food['category']]->id,
                    'serving_size_g' => 100,
                    'calories' => $food['calories'],
                    'protein' => $food['protein'],
                    'carbohydrate' => $food['carbohydrate'],
                    'fat' => $food['fat'],
                ]
            );
        }
    }
}
