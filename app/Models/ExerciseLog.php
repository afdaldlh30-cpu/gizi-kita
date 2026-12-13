<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExerciseLog extends Model
{
    protected $fillable = [
        'user_id',
        'exercise_id',
        'logged_at',
        'duration_min',
        'calories_burned',
    ];

    protected function casts(): array
    {
        return [
            'logged_at' => 'date',
            'duration_min' => 'integer',
            'calories_burned' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}
