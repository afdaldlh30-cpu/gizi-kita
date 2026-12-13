<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exercise extends Model
{
    protected $fillable = [
        'name',
        'met',
    ];

    protected function casts(): array
    {
        return [
            'met' => 'decimal:1',
        ];
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ExerciseLog::class);
    }
}
