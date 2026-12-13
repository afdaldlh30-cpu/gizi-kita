<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserFoodController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $foods = $user->customFoods()
            ->with('category')
            ->latest('id')
            ->paginate(12);

        return view('user.foods.index', compact('foods'));
    }

    public function create(): View
    {
        $categories = FoodCategory::orderBy('name')->get();

        return view('user.foods.form', [
            'food' => new Food(['serving_size_g' => 100]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();
        $data = $this->validatedData($request);

        $user->customFoods()->create([
            ...$data,
            'status' => $request->boolean('propose_public') ? 'pending' : 'approved',
        ]);

        $msg = $request->boolean('propose_public')
            ? 'Makanan kustom dibuat dan diusulkan ke admin untuk database umum.'
            : 'Makanan kustom pribadi berhasil dibuat.';

        return redirect()->route('my-foods.index')->with('success', $msg);
    }

    public function edit(Food $makanan_saya): View
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('update', $makanan_saya);
        $categories = FoodCategory::orderBy('name')->get();

        return view('user.foods.form', [
            'food' => $makanan_saya,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Food $makanan_saya): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('update', $makanan_saya);
        $data = $this->validatedData($request);

        $makanan_saya->update([
            ...$data,
            'status' => $request->boolean('propose_public') ? 'pending' : $makanan_saya->status,
        ]);

        return redirect()->route('my-foods.index')->with('success', 'Makanan kustom berhasil diperbarui.');
    }

    public function destroy(Food $makanan_saya): RedirectResponse
    {
        Gate::forUser(Auth::guard('web')->user())->authorize('delete', $makanan_saya);
        $makanan_saya->delete();

        return redirect()->route('my-foods.index')->with('success', 'Makanan kustom berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:food_categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'serving_size_g' => ['required', 'numeric', 'min:1', 'max:5000'],
            'calories' => ['required', 'numeric', 'min:0', 'max:900'],
            'protein' => ['required', 'numeric', 'min:0', 'max:100'],
            'carbohydrate' => ['required', 'numeric', 'min:0', 'max:100'],
            'fat' => ['required', 'numeric', 'min:0', 'max:100'],
            'fiber' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sugar' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sodium' => ['nullable', 'numeric', 'min:0', 'max:50000'],
        ]);
    }
}
