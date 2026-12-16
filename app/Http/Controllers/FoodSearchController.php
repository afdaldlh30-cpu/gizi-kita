<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FoodSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 1) {
            return response()->json([]);
        }

        /** @var User|null $user */
        $user = Auth::guard('web')->user();

        $qLower = mb_strtolower($q);

        $foods = Food::visibleTo($user)
            ->with(['category:id,name', 'servings:id,food_id,label,grams'])
            ->whereRaw('LOWER(name) LIKE ?', ["%{$qLower}%"])
            ->orderByRaw(
                'CASE WHEN LOWER(name) = ? THEN 0 WHEN LOWER(name) LIKE ? THEN 1 WHEN LOWER(name) LIKE ? THEN 2 ELSE 3 END, LENGTH(name) ASC, name ASC',
                [$qLower, $qLower.',%', $qLower.'%']
            )
            ->limit(30)
            ->get()
            ->map(fn (Food $food) => [
                'id' => $food->id,
                'name' => $food->name,
                'category' => $food->category?->name,
                'serving_size_g' => (float) $food->serving_size_g,
                'calories' => (float) $food->calories,
                'protein' => (float) $food->protein,
                'carbohydrate' => (float) $food->carbohydrate,
                'fat' => (float) $food->fat,
                'servings' => $food->servings->map(fn ($s) => [
                    'label' => $s->label,
                    'grams' => (float) $s->grams,
                ])->values(),
            ]);

        return response()->json($foods);
    }
}
