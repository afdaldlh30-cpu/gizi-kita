<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodLog extends Model
{
    protected $fillable = [
        'user_id',
        'food_id',
        'logged_at',
        'meal_type',
        'quantity_g',
        'serving_label',
        'calories',
        'protein',
        'carbohydrate',
        'fat',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'date',
            'quantity_g' => 'decimal:2',
            'calories' => 'decimal:2',
            'protein' => 'decimal:2',
            'carbohydrate' => 'decimal:2',
            'fat' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }
}
