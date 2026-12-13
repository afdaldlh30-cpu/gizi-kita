<?php

namespace Database\Seeders;

use App\Models\Exercise;
use Illuminate\Database\Seeder;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Jalan Santai', 'met' => 3.5],
            ['name' => 'Jalan Cepat', 'met' => 4.5],
            ['name' => 'Jogging / Lari', 'met' => 8.0],
            ['name' => 'Bersepeda Santai', 'met' => 5.5],
            ['name' => 'Berenang', 'met' => 7.0],
            ['name' => 'Senam / Aerobik', 'met' => 6.0],
            ['name' => 'Yoga / Peregangan', 'met' => 2.5],
            ['name' => 'Angkat Beban', 'met' => 5.0],
            ['name' => 'Bulu Tangkis', 'met' => 5.5],
            ['name' => 'Futsal / Sepak Bola', 'met' => 7.0],
        ];

        foreach ($items as $item) {
            Exercise::updateOrCreate(
                ['name' => $item['name']],
                ['met' => $item['met']]
            );
        }
    }
}
