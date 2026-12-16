<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ArticleCategory::orderBy('name')->get();

        $articles = Article::published()
            ->with(['category', 'admin'])
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('kategori'))))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.mb_strtolower((string) $request->string('q')->trim()).'%';
                $q->where(fn ($sub) => $sub->whereRaw('LOWER(title) LIKE ?', [$term])->orWhereRaw('LOWER(excerpt) LIKE ?', [$term]));
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.articles.index', compact('articles', 'categories'));
    }

    public function show(string $slug): View
    {
        $article = Article::published()
            ->with(['category', 'admin'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.articles.show', compact('article', 'related'));
    }
}
