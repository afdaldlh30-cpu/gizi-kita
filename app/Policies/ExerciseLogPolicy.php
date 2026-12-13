<?php

namespace App\Policies;

use App\Models\ExerciseLog;
use App\Models\User;

class ExerciseLogPolicy
{
    public function delete(User $user, ExerciseLog $exerciseLog): bool
    {
        return $exerciseLog->user_id === $user->id;
    }
}
