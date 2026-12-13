<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\FoodServing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodServingSeeder extends Seeder
{
    public function run(): void
    {
        $categoryServings = [
            'Telur' => [
                ['label' => '1 butir', 'grams' => 55],
                ['label' => '2 butir', 'grams' => 110],
            ],
            'Buah' => [
                ['label' => '1 buah kecil', 'grams' => 80],
                ['label' => '1 buah sedang', 'grams' => 120],
                ['label' => '1 buah besar', 'grams' => 180],
            ],
            'Daging dan Unggas' => [
                ['label' => '1 potong sedang', 'grams' => 100],
                ['label' => '1 potong kecil', 'grams' => 50],
            ],
            'Ikan, Kerang dan Udang' => [
                ['label' => '1 ekor / potong', 'grams' => 100],
                ['label' => '1 potong kecil', 'grams' => 50],
            ],
            'Serealia' => [
                ['label' => '1 piring / porsi', 'grams' => 200],
                ['label' => '1 centong / mangkok kecil', 'grams' => 100],
            ],
            'Umbi' => [
                ['label' => '1 buah sedang', 'grams' => 150],
                ['label' => '1 potong', 'grams' => 75],
            ],
            'Sayur' => [
                ['label' => '1 mangkok', 'grams' => 100],
                ['label' => '1 porsi kecil', 'grams' => 50],
            ],
            'Kacang, Biji dan Bean' => [
                ['label' => '1 potong sedang', 'grams' => 50],
                ['label' => '2 potong', 'grams' => 100],
            ],
            'Minuman' => [
                ['label' => '1 gelas', 'grams' => 250],
                ['label' => '1 cangkir', 'grams' => 180],
            ],
            'Susu' => [
                ['label' => '1 gelas', 'grams' => 250],
                ['label' => '1 sendok makan', 'grams' => 15],
            ],
            'Lemak dan Minyak' => [
                ['label' => '1 sendok teh', 'grams' => 5],
                ['label' => '1 sendok makan', 'grams' => 15],
            ],
            'Gula, Sirup dan Konfeksio' => [
                ['label' => '1 sendok teh', 'grams' => 5],
                ['label' => '1 sendok makan', 'grams' => 15],
            ],
        ];

        $categories = FoodCategory::whereIn('name', array_keys($categoryServings))->get()->keyBy('name');
        $now = now();

        DB::transaction(function () use ($categories, $categoryServings, $now) {
            FoodServing::query()->delete();
            $rows = [];

            foreach ($categoryServings as $catName => $servings) {
                $cat = $categories->get($catName);
                if (! $cat) {
                    continue;
                }

                $foodIds = Food::where('category_id', $cat->id)->pluck('id');
                foreach ($foodIds as $foodId) {
                    foreach ($servings as $serving) {
                        $rows[] = [
                            'food_id' => $foodId,
                            'label' => $serving['label'],
                            'grams' => $serving['grams'],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
            }

            foreach (array_chunk($rows, 1000) as $chunk) {
                FoodServing::insert($chunk);
            }
        });
    }
}
