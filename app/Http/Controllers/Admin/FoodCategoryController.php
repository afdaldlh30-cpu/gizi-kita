<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FoodCategoryController extends Controller
{
    public function index(): View
    {
        $categories = FoodCategory::withCount('foods')->orderBy('name')->get();

        return view('admin.food-categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:food_categories,name']]);

        FoodCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return back()->with('success', 'Kategori makanan berhasil ditambahkan.');
    }

    public function update(Request $request, FoodCategory $kategori_makanan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:food_categories,name,'.$kategori_makanan->id],
        ]);

        $kategori_makanan->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return back()->with('success', 'Kategori makanan berhasil diperbarui.');
    }

    public function destroy(FoodCategory $kategori_makanan): RedirectResponse
    {
        $kategori_makanan->delete();

        return back()->with('success', 'Kategori makanan berhasil dihapus.');
    }
}
