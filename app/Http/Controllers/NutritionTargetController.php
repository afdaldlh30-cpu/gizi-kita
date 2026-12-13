<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NutritionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NutritionTargetController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load(['profile', 'nutritionTarget']);
        $profile = $user->profile;
        $latestMeasurement = $user->measurements()->latest('measured_at')->latest('id')->first();

        $weightKg = (float) ($profile?->weight_kg ?? $latestMeasurement?->weight_kg ?? 0);
        $heightCm = (float) ($profile?->height_cm ?? $latestMeasurement?->height_cm ?? 0);
        $age = $user->age;
        $gender = $user->gender;
        $activity = $profile?->activity_level ?? 'light';
        $goal = $profile?->goal ?? 'maintain';
        $pace = $profile?->goal_pace ?? 'moderate';
        $targetWeightKg = $profile?->target_weight_kg !== null ? (float) $profile->target_weight_kg : null;

        $calculated = null;
        if ($user->isAdult() && $weightKg > 0 && $heightCm > 0 && $age !== null && $gender !== null) {
            $bmr = NutritionService::bmr($weightKg, $heightCm, $age, $gender);
            $tdee = NutritionService::tdee($bmr, $activity);
            $adjustment = NutritionService::adjustmentFor($goal, $pace);
            $calories = NutritionService::targetCalories($tdee, $goal, $pace);
            $ratio = NutritionService::macroRatioForGoal($goal);
            $macros = NutritionService::macros($calories, $ratio);
            $estimatedWeeks = NutritionService::estimatedWeeksToGoal($weightKg, $targetWeightKg, $adjustment);

            $calculated = [
                'bmr' => $bmr,
                'tdee' => $tdee,
                'adjustment' => $adjustment,
                'calories' => $calories,
                'ratio' => $ratio,
                'macros' => $macros,
                'weight_kg' => $weightKg,
                'height_cm' => $heightCm,
                'estimated_weeks' => $estimatedWeeks,
                'below_safe' => NutritionService::isBelowSafeMinimum($calories, $gender),
                'safe_min' => NutritionService::safeMinimum($gender),
            ];
        }

        return view('user.targets.index', [
            'user' => $user,
            'target' => $user->nutritionTarget,
            'calculated' => $calculated,
            'activity' => $activity,
            'goal' => $goal,
            'pace' => $pace,
            'targetWeightKg' => $targetWeightKg,
            'weightKg' => $weightKg,
            'heightCm' => $heightCm,
            'disclaimer' => NutritionService::DISCLAIMER,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('profile');

        if (! $user->isAdult()) {
            return back()->withErrors([
                'target' => 'Fitur target kalori hanya tersedia untuk pengguna dewasa (≥ 18 tahun).',
            ]);
        }

        $mode = $request->input('mode', 'auto');

        if ($mode === 'manual') {
            $data = $request->validate([
                'calories' => ['required', 'integer', 'min:800', 'max:6000'],
                'protein_g' => ['required', 'integer', 'min:10', 'max:500'],
                'carbohydrate_g' => ['required', 'integer', 'min:10', 'max:900'],
                'fat_g' => ['required', 'integer', 'min:10', 'max:300'],
                'goal' => ['nullable', Rule::in(array_keys(NutritionService::GOAL_LABELS))],
            ]);

            $user->nutritionTarget()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'goal' => $data['goal'] ?? $user->goal ?? 'maintain',
                    'calories' => $data['calories'],
                    'protein_g' => $data['protein_g'],
                    'carbohydrate_g' => $data['carbohydrate_g'],
                    'fat_g' => $data['fat_g'],
                    'is_manual' => true,
                ]
            );

            $gender = $user->gender ?? 'P';
            if (NutritionService::isBelowSafeMinimum((int) $data['calories'], $gender)) {
                $min = NutritionService::safeMinimum($gender);

                return back()
                    ->with('success', 'Target kalori manual berhasil disimpan.')
                    ->with('warning', "Perhatian: Target kalori di bawah batas aman umum ({$min} kkal). Konsultasikan dengan tenaga medis.");
            }

            return back()->with('success', 'Target kalori manual berhasil disimpan.');
        }

        $data = $request->validate([
            'weight_kg' => ['required', 'numeric', 'min:20', 'max:300'],
            'height_cm' => ['required', 'numeric', 'min:100', 'max:250'],
            'activity_level' => ['required', Rule::in(array_keys(NutritionService::ACTIVITY_LABELS))],
            'goal' => ['required', Rule::in(array_keys(NutritionService::GOAL_LABELS))],
            'goal_pace' => ['nullable', Rule::in(array_keys(NutritionService::PACE_LABELS))],
            'target_weight_kg' => ['nullable', 'numeric', 'min:25', 'max:300'],
        ]);

        $pace = $data['goal_pace'] ?? 'moderate';

        $user->profile()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'weight_kg' => $data['weight_kg'],
                'height_cm' => $data['height_cm'],
                'activity_level' => $data['activity_level'],
                'goal' => $data['goal'],
                'goal_pace' => $pace,
                'target_weight_kg' => $data['target_weight_kg'] ?? null,
            ]
        );

        $gender = $user->gender ?? 'P';
        $bmr = NutritionService::bmr((float) $data['weight_kg'], (float) $data['height_cm'], (int) $user->age, $gender);
        $tdee = NutritionService::tdee($bmr, $data['activity_level']);
        $adjustment = NutritionService::adjustmentFor($data['goal'], $pace);
        $calories = NutritionService::targetCalories($tdee, $data['goal'], $pace);
        $macros = NutritionService::macros($calories, NutritionService::macroRatioForGoal($data['goal']));

        $user->nutritionTarget()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'tdee_kcal' => (int) $tdee,
                'goal' => $data['goal'],
                'calorie_adjustment' => $adjustment,
                'calories' => $calories,
                'protein_g' => $macros['protein_g'],
                'carbohydrate_g' => $macros['carbohydrate_g'],
                'fat_g' => $macros['fat_g'],
                'is_manual' => false,
            ]
        );

        $redirect = back()->with('success', 'Target kalori & makronutrisi berhasil dihitung dan disimpan.');
        if (NutritionService::isBelowSafeMinimum($calories, $gender)) {
            $min = NutritionService::safeMinimum($gender);
            $redirect->with('warning', "Perhatian: Hasil defisit berada di bawah batas aman umum ({$min} kkal). Pertimbangkan intensitas yang lebih ringan atau konsultasikan dengan ahli gizi.");
        }

        return $redirect;
    }
}
