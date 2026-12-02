<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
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
