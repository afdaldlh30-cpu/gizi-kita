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
        'lose' => 'Defisit Kalori (Turun Berat Badan)',
        'maintain' => 'Maintenance (Jaga Berat Badan)',
        'gain' => 'Surplus Kalori (Naik Berat Badan)',
    ];

    public const PACE_LABELS = [
        'mild' => 'Ringan (±250 kkal/hari · ~0,25 kg/minggu)',
        'moderate' => 'Sedang (±500 kkal/hari · ~0,5 kg/minggu)',
        'aggressive' => 'Agresif (−750 kkal/hari · khusus defisit)',
    ];

    private const ACTIVITY_FACTORS = [
        'sedentary' => 1.2,
        'light' => 1.375,
        'moderate' => 1.55,
        'active' => 1.725,
    ];

    private const GOAL_ADJUSTMENTS = [
        'lose' => ['mild' => -250, 'moderate' => -500, 'aggressive' => -750],
        'maintain' => ['mild' => 0, 'moderate' => 0, 'aggressive' => 0],
        'gain' => ['mild' => 250, 'moderate' => 500, 'aggressive' => 500],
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

    public static function adjustmentFor(string $goal, ?string $pace = 'moderate'): int
    {
        $paceKey = $pace && isset(self::GOAL_ADJUSTMENTS[$goal][$pace]) ? $pace : 'moderate';

        return self::GOAL_ADJUSTMENTS[$goal][$paceKey] ?? 0;
    }

    public static function targetCalories(float $tdee, string $goal, ?string $pace = 'moderate'): int
    {
        $adjust = self::adjustmentFor($goal, $pace);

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
     * Rasio makro per tujuan:
     * - Defisit (lose): Karbo 40%, Protein 30%, Lemak 30%
     * - Surplus (gain): Karbo 50%, Protein 25%, Lemak 25%
     * - Maintenance: Karbo 50%, Protein 20%, Lemak 30%
     *
     * @return array{0: int, 1: int, 2: int}
     */
    public static function macroRatioForGoal(string $goal): array
    {
        return match ($goal) {
            'lose' => [40, 30, 30],
            'gain' => [50, 25, 25],
            default => [50, 20, 30],
        };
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

    /**
     * Estimasi jumlah minggu untuk mencapai berat target berdasarkan 7.700 kkal ≈ 1 kg.
     */
    public static function estimatedWeeksToGoal(?float $currentKg, ?float $targetKg, int $dailyAdjustment): ?int
    {
        if ($currentKg === null || $targetKg === null || $dailyAdjustment === 0) {
            return null;
        }

        $diffKg = $targetKg - $currentKg;
        if (($dailyAdjustment < 0 && $diffKg >= 0) || ($dailyAdjustment > 0 && $diffKg <= 0)) {
            return null;
        }

        $totalKcal = abs($diffKg) * 7700;
        $weeklyKcal = abs($dailyAdjustment) * 7;

        return max(1, (int) ceil($totalKcal / $weeklyKcal));
    }

    /**
     * Evaluasi status kalori bersih (masuk - olahraga) terhadap target dan TDEE sesuai tujuan.
     *
     * @return array{label: string, badge_class: string, detail: string}
     */
    public static function goalStatus(?string $goal, int $netCalories, int $targetCalories, ?int $tdeeCalories = null): array
    {
        if ($netCalories <= 0) {
            return [
                'label' => 'Belum Ada Catatan',
                'badge_class' => 'bg-slate-100 text-slate-600 border-slate-200',
                'detail' => 'Catat makanan Anda untuk melihat status defisit, surplus, atau maintenance hari ini.',
            ];
        }

        $tdee = $tdeeCalories ?? $targetCalories;
        $diffFromTdee = $netCalories - $tdee;

        if ($goal === 'lose') {
            if ($netCalories <= $targetCalories + 100) {
                $deficit = max(0, $tdee - $netCalories);

                return [
                    'label' => 'Defisit Tercapai',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'detail' => $tdeeCalories ? "Defisit {$deficit} kkal dari TDEE hari ini." : 'Asupan bersih masih dalam batas target defisit.',
                ];
            }
            if ($netCalories <= $tdee) {
                return [
                    'label' => 'Defisit Ringan',
                    'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'detail' => 'Masih di bawah TDEE, namun sedikit di atas target defisit harian.',
                ];
            }

            return [
                'label' => 'Melebihi TDEE (Surplus)',
                'badge_class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'detail' => 'Kalori bersih melebihi TDEE (+'.$diffFromTdee.' kkal).',
            ];
        }

        if ($goal === 'gain') {
            if ($netCalories >= $targetCalories - 100) {
                $surplus = max(0, $netCalories - $tdee);

                return [
                    'label' => 'Surplus Tercapai',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'detail' => $tdeeCalories ? "Surplus +{$surplus} kkal di atas TDEE hari ini." : 'Asupan bersih mencapai target surplus.',
                ];
            }

            return [
                'label' => 'Belum Mencapai Surplus',
                'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'detail' => 'Kurang '.($targetCalories - $netCalories).' kkal lagi untuk mencapai target surplus.',
            ];
        }

        // Maintenance / default
        $diffFromTarget = abs($netCalories - $targetCalories);
        if ($diffFromTarget <= 150) {
            return [
                'label' => 'Seimbang (Maintenance)',
                'badge_class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'detail' => 'Kalori bersih berada di kisaran target maintenance.',
            ];
        }

        return [
            'label' => $netCalories < $targetCalories ? 'Di Bawah Target' : 'Di Atas Target',
            'badge_class' => 'bg-amber-50 text-amber-800 border-amber-200',
            'detail' => 'Selisih '.($netCalories - $targetCalories).' kkal dari target maintenance.',
        ];
    }
}
