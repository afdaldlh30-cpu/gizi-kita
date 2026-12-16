<?php

namespace App\Models;

use App\Models\Concerns\HashesPasswordWithPlainPreview;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HashesPasswordWithPlainPreview, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'password_plain',
    ];

    protected $hidden = [
        'password',
        'password_plain',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function nutritionTarget(): HasOne
    {
        return $this->hasOne(NutritionTarget::class);
    }

    public function foodLogs(): HasMany
    {
        return $this->hasMany(FoodLog::class);
    }

    public function exerciseLogs(): HasMany
    {
        return $this->hasMany(ExerciseLog::class);
    }

    public function customFoods(): HasMany
    {
        return $this->hasMany(Food::class);
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    public function favoriteFoods(): BelongsToMany
    {
        return $this->belongsToMany(Food::class, 'favorite_foods')->withTimestamps();
    }

    public function getActivityLevelAttribute(): ?string
    {
        return $this->profile?->activity_level;
    }

    public function getGoalAttribute(): ?string
    {
        return $this->profile?->goal;
    }

    public function getGoalPaceAttribute(): ?string
    {
        return $this->profile?->goal_pace;
    }

    public function getBirthDateAttribute(): ?Carbon
    {
        return $this->profile?->birth_date;
    }

    public function getGenderAttribute(): ?string
    {
        return $this->profile?->gender;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->profile?->birth_date?->age;
    }

    public function isAdult(): bool
    {
        return $this->profile?->birth_date !== null && $this->profile->birth_date->age >= 18;
    }
}
