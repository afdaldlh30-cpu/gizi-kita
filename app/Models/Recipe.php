<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'servings',
    ];

    protected function casts(): array
    {
        return [
            'servings' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecipeItem::class);
    }

    /**
     * @return array{calories: float, protein: float, carbohydrate: float, fat: float}
     */
    public function perServingNutrition(): array
    {
        $totals = ['calories' => 0.0, 'protein' => 0.0, 'carbohydrate' => 0.0, 'fat' => 0.0];

        foreach ($this->items as $item) {
            if (! $item->food) {
                continue;
            }
            $ratio = (float) $item->quantity_g / max(1.0, (float) $item->food->serving_size_g);
            $totals['calories'] += (float) $item->food->calories * $ratio;
            $totals['protein'] += (float) $item->food->protein * $ratio;
            $totals['carbohydrate'] += (float) $item->food->carbohydrate * $ratio;
            $totals['fat'] += (float) $item->food->fat * $ratio;
        }

        $servings = max(1, (int) $this->servings);

        return [
            'calories' => round($totals['calories'] / $servings, 1),
            'protein' => round($totals['protein'] / $servings, 1),
            'carbohydrate' => round($totals['carbohydrate'] / $servings, 1),
            'fat' => round($totals['fat'] / $servings, 1),
        ];
    }
}
