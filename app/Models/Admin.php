<?php

namespace App\Models;

use App\Models\Concerns\HashesPasswordWithPlainPreview;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory, HashesPasswordWithPlainPreview;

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
        return [];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
