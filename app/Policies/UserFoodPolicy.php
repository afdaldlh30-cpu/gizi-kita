<?php

namespace App\Policies;

use App\Models\Food;
use App\Models\User;

class UserFoodPolicy
{
    public function update(User $user, Food $food): bool
    {
        return $food->user_id === $user->id;
    }

    public function delete(User $user, Food $food): bool
    {
        return $food->user_id === $user->id;
    }
}
