<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Services\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with(['category', 'admin'])
            ->latest()
            ->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $categories = ArticleCategory::orderBy('name')->get();

        return view('admin.articles.form', ['article' => new Article(), 'categories' => $categories]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isPublished = $request->boolean('is_published');

        $thumbnailPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('articles', 'public')
            : null;

        Article::create([
            'admin_id' => Auth::guard('admin')->id(),
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'excerpt' => $data['excerpt'],
            'content' => HtmlSanitizer::clean($data['content']),
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $artikel): View
    {
        $categories = ArticleCategory::orderBy('name')->get();

        return view('admin.articles.form', ['article' => $artikel, 'categories' => $categories]);
    }

    public function update(ArticleRequest $request, Article $artikel): RedirectResponse
    {
        $data = $request->validated();
        $isPublished = $request->boolean('is_published');

        $thumbnailPath = $artikel->thumbnail;
        if ($request->hasFile('thumbnail')) {
            if ($thumbnailPath) {
                Storage::disk('public')->delete($thumbnailPath);
            }
            $thumbnailPath = $request->file('thumbnail')->store('articles', 'public');
        }

        $artikel->update([
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title'], $artikel->id),
            'excerpt' => $data['excerpt'],
            'content' => HtmlSanitizer::clean($data['content']),
            'thumbnail' => $thumbnailPath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? ($artikel->published_at ?? now()) : null,
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $artikel): RedirectResponse
    {
        if ($artikel->thumbnail) {
            Storage::disk('public')->delete($artikel->thumbnail);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
