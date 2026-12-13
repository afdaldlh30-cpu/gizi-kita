<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use App\Services\BmiService;
use App\Services\DailySummaryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->load(['profile', 'nutritionTarget']);

        $recentMeasurements = $user->measurements()
            ->orderByDesc('measured_at')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        $latestMeasurement = $recentMeasurements->first();
        $latestBmiMeta = $latestMeasurement
            ? BmiService::meta($latestMeasurement->bmi_category)
            : null;

        $chartMeasurements = $user->measurements()
            ->orderBy('measured_at')
            ->orderBy('id')
            ->get(['measured_at', 'weight_kg', 'bmi']);

        $latestArticles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        $todaySummary = DailySummaryService::forDate($user, today());
        $streak = DailySummaryService::streak($user);

        return view('user.dashboard', compact(
            'user',
            'recentMeasurements',
            'latestMeasurement',
            'latestBmiMeta',
            'chartMeasurements',
            'latestArticles',
            'todaySummary',
            'streak'
        ));
    }
}
