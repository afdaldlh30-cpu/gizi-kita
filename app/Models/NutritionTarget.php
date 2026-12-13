<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutritionTarget extends Model
{
    protected $fillable = [
        'user_id',
        'calories',
        'protein_g',
        'carbohydrate_g',
        'fat_g',
        'is_manual',
    ];

    protected function casts(): array
    {
        return [
            'calories' => 'integer',
            'protein_g' => 'integer',
            'carbohydrate_g' => 'integer',
            'fat_g' => 'integer',
            'is_manual' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
