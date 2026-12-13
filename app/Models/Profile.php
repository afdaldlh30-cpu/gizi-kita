<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'birth_date',
        'gender',
        'height_cm',
        'weight_kg',
        'activity_level',
        'goal',
        'goal_pace',
        'target_weight_kg',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'height_cm' => 'decimal:2',
            'weight_kg' => 'decimal:2',
            'target_weight_kg' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date instanceof Carbon ? $this->birth_date->age : null;
    }
}
