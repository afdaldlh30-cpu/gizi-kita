<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FoodSuggestionController extends Controller
{
    public function index(): View
    {
        $suggestions = Food::with(['category', 'favoritedBy'])
            ->whereNotNull('user_id')
            ->where('status', 'pending')
            ->latest('id')
            ->paginate(15);

        return view('admin.food-suggestions.index', compact('suggestions'));
    }

    public function approve(Food $food): RedirectResponse
    {
        $food->update([
            'status' => 'approved',
            'user_id' => null,
        ]);

        return back()->with('success', "Usulan makanan '{$food->name}' disetujui dan masuk ke database umum.");
    }

    public function reject(Food $food): RedirectResponse
    {
        $food->update(['status' => 'rejected']);

        return back()->with('success', "Usulan makanan '{$food->name}' ditolak.");
    }
}
