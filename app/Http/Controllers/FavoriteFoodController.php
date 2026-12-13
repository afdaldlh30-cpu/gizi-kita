<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class FavoriteFoodController extends Controller
{
    public function store(Food $food): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $visibleFood = Food::visibleTo($user)->findOrFail($food->id);

        $user->favoriteFoods()->syncWithoutDetaching([$visibleFood->id]);

        return back()->with('success', "{$visibleFood->name} ditambahkan ke favorit.");
    }

    public function destroy(Food $food): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->favoriteFoods()->detach($food->id);

        return back()->with('success', "{$food->name} dihapus dari favorit.");
    }
}
