<?php

namespace App\Services;

class NutritionService
{
    public const DISCLAIMER = 'Target kalori, makronutrisi, dan kalori terbakar adalah estimasi umum, bukan diagnosis atau resep medis. Untuk penilaian lebih lanjut, silakan konsultasi dengan dokter atau ahli gizi.';

    public const ACTIVITY_LABELS = [
        'sedentary' => 'Sangat Jarang Olahraga (Sedentary)',
        'light' => 'Ringan (1–3 hari/minggu)',
        'moderate' => 'Sedang (3–5 hari/minggu)',
        'active' => 'Berat (6–7 hari/minggu)',
    ];

    public const GOAL_LABELS = [
        'lose' => 'Turun Berat Badan (−500 kkal)',
        'maintain' => 'Jaga Berat Badan',
        'gain' => 'Naik Berat Badan (+300 kkal)',
    ];

    private const ACTIVITY_FACTORS = [
        'sedentary' => 1.2,
        'light' => 1.375,
        'moderate' => 1.55,
        'active' => 1.725,
    ];

    private const GOAL_ADJUST = [
        'lose' => -500,
        'maintain' => 0,
        'gain' => 300,
    ];

    public static function bmr(float $kg, float $cm, int $age, string $gender): float
    {
        $base = 10 * $kg + 6.25 * $cm - 5 * $age;

        return round($gender === 'L' ? $base + 5 : $base - 161, 0);
    }

    public static function tdee(float $bmr, string $activity): float
    {
        $factor = self::ACTIVITY_FACTORS[$activity] ?? 1.2;

        return round($bmr * $factor, 0);
    }

    public static function targetCalories(float $tdee, string $goal): int
    {
        $adjust = self::GOAL_ADJUST[$goal] ?? 0;

        return max(800, (int) round($tdee + $adjust));
    }

    public static function safeMinimum(string $gender): int
    {
        return $gender === 'L' ? 1500 : 1200;
    }

    public static function isBelowSafeMinimum(int $calories, string $gender): bool
    {
        return $calories < self::safeMinimum($gender);
    }

    /**
     * Pembagian makro default: karbo 50%, protein 20%, lemak 30%.
     *
     * @param  array{0: int, 1: int, 2: int}  $ratio
     * @return array{carbohydrate_g: int, protein_g: int, fat_g: int}
     */
    public static function macros(int $kcal, array $ratio = [50, 20, 30]): array
    {
        return [
            'carbohydrate_g' => (int) round($kcal * $ratio[0] / 100 / 4),
            'protein_g' => (int) round($kcal * $ratio[1] / 100 / 4),
            'fat_g' => (int) round($kcal * $ratio[2] / 100 / 9),
        ];
    }

    public static function caloriesBurned(float $met, float $kg, int $minutes): float
    {
        return round($met * $kg * ($minutes / 60), 1);
    }
}
