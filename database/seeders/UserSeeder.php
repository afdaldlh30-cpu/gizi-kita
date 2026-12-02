<?php

namespace Database\Seeders;

use App\Models\Measurement;
use App\Models\User;
use App\Services\BmiService;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'budi@gizikita.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'birth_date' => '1998-05-14',
                'gender' => 'L',
                'height_cm' => 170,
                'weight_kg' => 69.5,
            ]
        );

        if ($user->measurements()->count() === 0) {
            $samples = [
                ['months_ago' => 4, 'weight' => 74.5, 'height' => 170, 'note' => 'Pengukuran awal'],
                ['months_ago' => 3, 'weight' => 73.2, 'height' => 170, 'note' => 'Mulai rutin jalan pagi'],
                ['months_ago' => 2, 'weight' => 71.8, 'height' => 170, 'note' => 'Kurangi minuman manis'],
                ['months_ago' => 1, 'weight' => 70.4, 'height' => 170, 'note' => 'Porsi makan lebih seimbang'],
                ['months_ago' => 0, 'weight' => 69.5, 'height' => 170, 'note' => 'Target IMT normal tercapai'],
            ];

            foreach ($samples as $sample) {
                $bmi = BmiService::calculate($sample['weight'], $sample['height']);
                Measurement::create([
                    'user_id' => $user->id,
                    'weight_kg' => $sample['weight'],
                    'height_cm' => $sample['height'],
                    'bmi' => $bmi,
                    'bmi_category' => BmiService::category($bmi),
                    'measured_at' => now()->subMonths($sample['months_ago'])->toDateString(),
                    'note' => $sample['note'],
                ]);
            }
        }
    }
}
