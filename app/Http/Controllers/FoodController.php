<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(Request $request): View
    {
        $categories = FoodCategory::orderBy('name')->get();

        $foods = Food::with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('kategori'))))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q')->trim().'%'))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('public.foods.index', compact('foods', 'categories'));
    }

    public function show(Food $food): View
    {
        $food->load('category');

        return view('public.foods.show', compact('food'));
    }
}
