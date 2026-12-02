<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Food;
use App\Models\Measurement;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::count(),
            'active_users' => User::whereNotNull('email_verified_at')->count(),
            'articles' => Article::count(),
            'published_articles' => Article::where('is_published', true)->count(),
            'foods' => Food::count(),
            'measurements' => Measurement::count(),
        ];

        $latestArticles = Article::with('category')->latest()->take(5)->get();
        $latestUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArticles', 'latestUsers'));
    }
}
