<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Food;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestArticles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        $featuredFoods = Food::with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', compact('latestArticles', 'featuredFoods'));
    }
}
