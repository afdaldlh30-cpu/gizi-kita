<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'category_id',
        'user_id',
        'status',
        'name',
        'serving_size_g',
        'calories',
        'protein',
        'carbohydrate',
        'fat',
        'fiber',
        'sugar',
        'sodium',
    ];

    protected function casts(): array
    {
        return [
            'serving_size_g' => 'decimal:2',
            'calories' => 'decimal:2',
            'protein' => 'decimal:2',
            'carbohydrate' => 'decimal:2',
            'fat' => 'decimal:2',
            'fiber' => 'decimal:2',
            'sugar' => 'decimal:2',
            'sodium' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(FoodCategory::class, 'category_id');
    }

    public function servings(): HasMany
    {
        return $this->hasMany(FoodServing::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite_foods')->withTimestamps();
    }

    public function scopeVisibleTo(Builder $query, ?User $user = null): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where(function (Builder $pub) {
                $pub->where('status', 'approved')->whereNull('user_id');
            });

            if ($user) {
                $q->orWhere('user_id', $user->id);
            }
        });
    }
}
