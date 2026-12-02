<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ArticleCategory::withCount('articles')->orderBy('name')->get();

        return view('admin.article-categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:article_categories,name']]);

        ArticleCategory::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return back()->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function update(Request $request, ArticleCategory $kategori_artikel): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:article_categories,name,'.$kategori_artikel->id],
        ]);

        $kategori_artikel->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
        ]);

        return back()->with('success', 'Kategori artikel berhasil diperbarui.');
    }

    public function destroy(ArticleCategory $kategori_artikel): RedirectResponse
    {
        $kategori_artikel->delete();

        return back()->with('success', 'Kategori artikel berhasil dihapus.');
    }
}
