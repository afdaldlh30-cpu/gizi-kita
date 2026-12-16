<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'thumbnail',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Resolve the article thumbnail URL or category-based fallback illustration.
     */
    public function thumbnailUrl(): ?string
    {
        if ($this->thumbnail) {
            return asset('storage/'.$this->thumbnail);
        }

        $categoryImages = [
            'gizi-seimbang' => 'images/articles/gizi-seimbang.png',
            'tips-kesehatan' => 'images/articles/tips-kesehatan.jpg',
            'kebutuhan-nutrisi' => 'images/articles/kebutuhan-nutrisi.jpg',
            'pola-makan-sehat' => 'images/articles/pola-makan-sehat.jpg',
        ];

        $path = $categoryImages[$this->category?->slug] ?? null;

        return $path ? asset($path) : null;
    }
}
