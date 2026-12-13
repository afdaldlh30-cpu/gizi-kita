<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodServing extends Model
{
    protected $fillable = [
        'food_id',
        'label',
        'grams',
    ];

    protected function casts(): array
    {
        return [
            'grams' => 'decimal:2',
        ];
    }

    public function food(): BelongsTo
    {
        return $this->belongsTo(Food::class);
    }
}
