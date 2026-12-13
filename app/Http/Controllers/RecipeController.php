<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Recipe;
use App\Models\User;
use App\Services\DailySummaryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $recipes = $user->recipes()
            ->with(['items.food'])
            ->latest('id')
            ->paginate(12);

        return view('user.recipes.index', compact('recipes'));
    }

    public function create(): View
    {
        return view('user.recipes.form', [
            'recipe' => new Recipe(['servings' => 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $data = $this->validateRecipe($request, $user);

        $recipe = DB::transaction(function () use ($user, $data) {
            $recipe = $user->recipes()->create([
                'name' => $data['name'],
                'servings' => $data['servings'],
            ]);

            foreach ($data['items'] as $item) {
                $recipe->items()->create($item);
            }

            return $recipe;
        });

        return redirect()->route('recipes.show', $recipe)->with('success', 'Resep pribadi berhasil dibuat.');
    }

    public function show(Recipe $resep): View
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('view', $resep);
        $resep->load('items.food');

        return view('user.recipes.show', [
            'recipe' => $resep,
            'perServing' => $resep->perServingNutrition(),
        ]);
    }

    public function edit(Recipe $resep): View
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('update', $resep);
        $resep->load('items.food');

        return view('user.recipes.form', ['recipe' => $resep]);
    }

    public function update(Request $request, Recipe $resep): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        Gate::forUser($user)->authorize('update', $resep);
        $data = $this->validateRecipe($request, $user);

        DB::transaction(function () use ($resep, $data) {
            $resep->update([
                'name' => $data['name'],
                'servings' => $data['servings'],
            ]);

            $resep->items()->delete();
            foreach ($data['items'] as $item) {
                $resep->items()->create($item);
            }
        });

        return redirect()->route('recipes.show', $resep)->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Recipe $resep): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('delete', $resep);
        $resep->delete();

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil dihapus.');
    }

    public function addToDiary(Request $request, Recipe $resep): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        Gate::forUser($user)->authorize('view', $resep);

        $data = $request->validate([
            'logged_at' => ['required', 'date', 'before_or_equal:'.now()->addDays(7)->toDateString()],
            'meal_type' => ['required', Rule::in(array_keys(DailySummaryService::MEAL_TYPES))],
            'portions' => ['required', 'numeric', 'min:0.25', 'max:20'],
        ]);

        $resep->load('items.food');
        $servings = max(1, (int) $resep->servings);
        $portionScale = (float) $data['portions'] / $servings;

        DB::transaction(function () use ($user, $resep, $data, $portionScale) {
            foreach ($resep->items as $item) {
                if (! $item->food) {
                    continue;
                }
                $qty = round((float) $item->quantity_g * $portionScale, 2);
                $ratio = $qty / max(1.0, (float) $item->food->serving_size_g);

                $user->foodLogs()->create([
                    'food_id' => $item->food->id,
                    'logged_at' => $data['logged_at'],
                    'meal_type' => $data['meal_type'],
                    'quantity_g' => $qty,
                    'serving_label' => "Resep: {$resep->name}",
                    'calories' => round((float) $item->food->calories * $ratio, 2),
                    'protein' => round((float) $item->food->protein * $ratio, 2),
                    'carbohydrate' => round((float) $item->food->carbohydrate * $ratio, 2),
                    'fat' => round((float) $item->food->fat * $ratio, 2),
                ]);
            }
        });

        return redirect()
            ->route('diary.index', ['tanggal' => $data['logged_at']])
            ->with('success', "{$data['portions']} porsi '{$resep->name}' berhasil ditambahkan ke diary.");
    }

    /**
     * @return array{name: string, servings: int, items: array<int, array{food_id: int, quantity_g: float}>}
     */
    private function validateRecipe(Request $request, User $user): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'servings' => ['required', 'integer', 'min:1', 'max:50'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.food_id' => ['required', 'integer', 'exists:foods,id'],
            'items.*.quantity_g' => ['required', 'numeric', 'gt:0', 'max:5000'],
        ]);

        $validatedItems = [];
        foreach ($data['items'] as $item) {
            $food = Food::visibleTo($user)->findOrFail($item['food_id']);
            $validatedItems[] = [
                'food_id' => $food->id,
                'quantity_g' => (float) $item['quantity_g'],
            ];
        }

        return [
            'name' => $data['name'],
            'servings' => (int) $data['servings'],
            'items' => $validatedItems,
        ];
    }
}
