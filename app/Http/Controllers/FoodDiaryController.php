<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodLog;
use App\Models\User;
use App\Services\DailySummaryService;
use App\Services\NutritionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FoodDiaryController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load('nutritionTarget');
        $date = $request->filled('tanggal')
            ? Carbon::parse($request->string('tanggal')->toString())
            : today();

        $summary = DailySummaryService::forDate($user, $date);

        $recentFoodIds = $user->foodLogs()
            ->select('food_id')
            ->latest('id')
            ->limit(30)
            ->pluck('food_id')
            ->unique()
            ->take(10);

        $recentFoods = $recentFoodIds->isNotEmpty()
            ? Food::visibleTo($user)->with('servings')->whereIn('id', $recentFoodIds)->get()
            : collect();

        $favoriteFoods = $user->favoriteFoods()
            ->with('servings')
            ->orderBy('name')
            ->limit(15)
            ->get();

        $recipes = $user->recipes()
            ->with('items.food')
            ->orderBy('name')
            ->get();

        return view('user.diary.index', [
            'user' => $user,
            'date' => $date,
            'summary' => $summary,
            'recentFoods' => $recentFoods,
            'favoriteFoods' => $favoriteFoods,
            'recipes' => $recipes,
            'disclaimer' => NutritionService::DISCLAIMER,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'food_id' => ['required', 'integer', 'exists:foods,id'],
            'logged_at' => ['required', 'date', 'before_or_equal:'.now()->addDays(7)->toDateString()],
            'meal_type' => ['required', Rule::in(array_keys(DailySummaryService::MEAL_TYPES))],
            'quantity_g' => ['required', 'numeric', 'gt:0', 'max:5000'],
            'serving_label' => ['nullable', 'string', 'max:60'],
        ]);

        $food = Food::visibleTo($user)->findOrFail($data['food_id']);
        $snapshot = $this->nutritionSnapshot($food, (float) $data['quantity_g']);

        $user->foodLogs()->create([
            'food_id' => $food->id,
            'logged_at' => $data['logged_at'],
            'meal_type' => $data['meal_type'],
            'quantity_g' => $data['quantity_g'],
            'serving_label' => $data['serving_label'] ?? null,
            ...$snapshot,
        ]);

        return redirect()
            ->route('diary.index', ['tanggal' => $data['logged_at']])
            ->with('success', "{$food->name} berhasil ditambahkan ke diary.");
    }

    public function update(Request $request, FoodLog $foodLog): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('update', $foodLog);

        $data = $request->validate([
            'meal_type' => ['required', Rule::in(array_keys(DailySummaryService::MEAL_TYPES))],
            'quantity_g' => ['required', 'numeric', 'gt:0', 'max:5000'],
        ]);

        $snapshot = $this->nutritionSnapshot($foodLog->food, (float) $data['quantity_g']);

        $foodLog->update([
            'meal_type' => $data['meal_type'],
            'quantity_g' => $data['quantity_g'],
            ...$snapshot,
        ]);

        return redirect()
            ->route('diary.index', ['tanggal' => $foodLog->logged_at->toDateString()])
            ->with('success', 'Catatan makanan berhasil diperbarui.');
    }

    public function destroy(FoodLog $foodLog): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('delete', $foodLog);

        $date = $foodLog->logged_at->toDateString();
        $foodLog->delete();

        return redirect()
            ->route('diary.index', ['tanggal' => $date])
            ->with('success', 'Catatan makanan berhasil dihapus.');
    }

    public function copy(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $data = $request->validate([
            'from_date' => ['required', 'date'],
            'to_date' => ['required', 'date', 'before_or_equal:'.now()->addDays(7)->toDateString()],
        ]);

        $sourceLogs = $user->foodLogs()
            ->whereDate('logged_at', $data['from_date'])
            ->get();

        if ($sourceLogs->isEmpty()) {
            return redirect()
                ->route('diary.index', ['tanggal' => $data['to_date']])
                ->withErrors(['copy' => 'Tidak ada catatan makanan pada tanggal sumber.']);
        }

        foreach ($sourceLogs as $log) {
            $user->foodLogs()->create([
                'food_id' => $log->food_id,
                'logged_at' => $data['to_date'],
                'meal_type' => $log->meal_type,
                'quantity_g' => $log->quantity_g,
                'serving_label' => $log->serving_label,
                'calories' => $log->calories,
                'protein' => $log->protein,
                'carbohydrate' => $log->carbohydrate,
                'fat' => $log->fat,
            ]);
        }

        return redirect()
            ->route('diary.index', ['tanggal' => $data['to_date']])
            ->with('success', "Berhasil menyalin {$sourceLogs->count()} catatan makanan.");
    }

    /**
     * @return array{calories: float, protein: float, carbohydrate: float, fat: float}
     */
    private function nutritionSnapshot(Food $food, float $quantityG): array
    {
        $base = max(1.0, (float) $food->serving_size_g);
        $ratio = $quantityG / $base;

        return [
            'calories' => round((float) $food->calories * $ratio, 2),
            'protein' => round((float) $food->protein * $ratio, 2),
            'carbohydrate' => round((float) $food->carbohydrate * $ratio, 2),
            'fat' => round((float) $food->fat * $ratio, 2),
        ];
    }
}
