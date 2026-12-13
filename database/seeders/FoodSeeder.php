<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/panganku_foods.json');
        $items = json_decode((string) file_get_contents($path), true);

        if (! is_array($items) || count($items) === 0) {
            return;
        }

        $categories = [
            'Serealia',
            'Umbi',
            'Kacang, Biji dan Bean',
            'Sayur',
            'Buah',
            'Daging dan Unggas',
            'Ikan, Kerang dan Udang',
            'Telur',
            'Susu',
            'Lemak dan Minyak',
            'Gula, Sirup dan Konfeksio',
            'Bumbu',
            'Minuman',
            'Suplemen',
        ];

        DB::transaction(function () use ($categories, $items) {
            Food::query()->delete();
            FoodCategory::query()->delete();

            $categoryMap = [];
            foreach ($categories as $name) {
                $categoryMap[$name] = FoodCategory::create([
                    'name' => $name,
                    'slug' => Str::slug($name),
                ])->id;
            }

            $now = now();
            $rows = [];
            foreach ($items as $item) {
                $categoryId = $categoryMap[$item['category']] ?? null;
                if (! $categoryId) {
                    continue;
                }

                $rows[] = [
                    'category_id' => $categoryId,
                    'name' => Str::limit(trim((string) $item['name']), 150, ''),
                    'serving_size_g' => 100,
                    'calories' => (float) ($item['calories'] ?? 0),
                    'protein' => (float) ($item['protein'] ?? 0),
                    'carbohydrate' => (float) ($item['carbohydrate'] ?? 0),
                    'fat' => (float) ($item['fat'] ?? 0),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            foreach (array_chunk($rows, 500) as $chunk) {
                Food::insert($chunk);
            }
        });
    }
}
