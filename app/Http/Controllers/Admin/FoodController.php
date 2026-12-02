<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FoodRequest;
use App\Models\Food;
use App\Models\FoodCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FoodController extends Controller
{
    public function index(): View
    {
        $foods = Food::with('category')->orderBy('name')->paginate(12);

        return view('admin.foods.index', compact('foods'));
    }

    public function create(): View
    {
        $categories = FoodCategory::orderBy('name')->get();

        return view('admin.foods.form', ['food' => new Food(['serving_size_g' => 100]), 'categories' => $categories]);
    }

    public function store(FoodRequest $request): RedirectResponse
    {
        Food::create($request->validated());

        return redirect()->route('admin.makanan.index')->with('success', 'Data makanan berhasil ditambahkan.');
    }

    public function edit(Food $makanan): View
    {
        $categories = FoodCategory::orderBy('name')->get();

        return view('admin.foods.form', ['food' => $makanan, 'categories' => $categories]);
    }

    public function update(FoodRequest $request, Food $makanan): RedirectResponse
    {
        $makanan->update($request->validated());

        return redirect()->route('admin.makanan.index')->with('success', 'Data makanan berhasil diperbarui.');
    }

    public function destroy(Food $makanan): RedirectResponse
    {
        $makanan->delete();

        return redirect()->route('admin.makanan.index')->with('success', 'Data makanan berhasil dihapus.');
    }
}
