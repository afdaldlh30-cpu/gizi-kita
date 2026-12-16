<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(Request $request): View
    {
        $categories = FoodCategory::orderBy('name')->get();
        /** @var User|null $user */
        $user = Auth::guard('web')->user();

        $foods = Food::visibleTo($user)
            ->with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('kategori'))))
            ->when($request->filled('q'), fn ($q) => $q->whereRaw('LOWER(name) LIKE ?', ['%'.mb_strtolower((string) $request->string('q')->trim()).'%']))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('public.foods.index', compact('foods', 'categories'));
    }

    public function show(Food $food): View
    {
        /** @var User|null $user */
        $user = Auth::guard('web')->user();
        abort_unless(
            ($food->status === 'approved' && $food->user_id === null) || ($user && $food->user_id === $user->id),
            404
        );

        $food->load(['category', 'servings']);
        $isFavorite = $user ? $user->favoriteFoods()->where('foods.id', $food->id)->exists() : false;
        $relatedArticles = Article::published()->with('category')->latest('published_at')->take(3)->get();

        return view('public.foods.show', compact('food', 'isFavorite', 'relatedArticles'));
    }
}
