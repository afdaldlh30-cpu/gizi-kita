<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;

class DailySummaryService
{
    public const MEAL_TYPES = [
        'breakfast' => 'Sarapan',
        'lunch' => 'Makan Siang',
        'dinner' => 'Makan Malam',
        'snack' => 'Camilan',
    ];

    /**
     * Summarize food logs and targets for a given date.
     *
     * @return array<string, mixed>
     */
    public static function forDate(User $user, Carbon|string $date): array
    {
        $dateStr = $date instanceof Carbon ? $date->toDateString() : Carbon::parse($date)->toDateString();

        $logs = $user->foodLogs()
            ->with('food.category')
            ->whereDate('logged_at', $dateStr)
            ->orderBy('id')
            ->get();

        $byMeal = [];
        foreach (array_keys(self::MEAL_TYPES) as $meal) {
            $mealLogs = $logs->where('meal_type', $meal)->values();
            $byMeal[$meal] = [
                'label' => self::MEAL_TYPES[$meal],
                'logs' => $mealLogs,
                'calories' => round((float) $mealLogs->sum('calories'), 1),
            ];
        }

        $consumed = [
            'calories' => round((float) $logs->sum('calories'), 0),
            'protein' => round((float) $logs->sum('protein'), 1),
            'carbohydrate' => round((float) $logs->sum('carbohydrate'), 1),
            'fat' => round((float) $logs->sum('fat'), 1),
        ];

        $target = $user->nutritionTarget;
        $targetCal = $target?->calories ?? 2000;
        $burnedCal = (int) round((float) $user->exerciseLogs()->whereDate('logged_at', $dateStr)->sum('calories_burned'));
        $netCalories = (int) $consumed['calories'] - $burnedCal;
        $remaining = $targetCal - $netCalories;
        $goal = $target?->goal ?? $user->goal;
        $tdeeCalories = $target?->tdee_kcal;
        $goalStatus = NutritionService::goalStatus($goal, $netCalories, $targetCal, $tdeeCalories);

        $macroKcal = ($consumed['carbohydrate'] * 4) + ($consumed['protein'] * 4) + ($consumed['fat'] * 9);
        $macroPct = $macroKcal > 0 ? [
            'carbohydrate' => (int) round(($consumed['carbohydrate'] * 4) / $macroKcal * 100),
            'protein' => (int) round(($consumed['protein'] * 4) / $macroKcal * 100),
            'fat' => (int) round(($consumed['fat'] * 9) / $macroKcal * 100),
        ] : ['carbohydrate' => 0, 'protein' => 0, 'fat' => 0];

        return [
            'date' => $dateStr,
            'logs' => $logs,
            'by_meal' => $byMeal,
            'consumed' => $consumed,
            'burned_calories' => $burnedCal,
            'net_calories' => $netCalories,
            'tdee_calories' => $tdeeCalories,
            'goal' => $goal,
            'goal_status' => $goalStatus,
            'target' => $target,
            'target_calories' => $targetCal,
            'remaining_calories' => $remaining,
            'macro_pct' => $macroPct,
        ];
    }

    /**
     * Count consecutive days (up to today or yesterday) with at least one food log.
     */
    public static function streak(User $user): int
    {
        $dates = $user->foodLogs()
            ->selectRaw('DATE(logged_at) as d')
            ->distinct()
            ->orderByDesc('d')
            ->pluck('d')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())
            ->values();

        if ($dates->isEmpty()) {
            return 0;
        }

        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        if ($dates[0] !== $today && $dates[0] !== $yesterday) {
            return 0;
        }

        $streak = 0;
        $cursor = Carbon::parse($dates[0]);

        foreach ($dates as $d) {
            if ($d === $cursor->toDateString()) {
                $streak++;
                $cursor->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}
