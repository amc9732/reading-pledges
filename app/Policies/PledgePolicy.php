<?php

namespace App\Policies;

use App\Models\Pledge;
use App\Models\User;

class PledgePolicy
{
    public function update(User $user, Pledge $model): bool
    {
        return $model->student->user_id === $user->id;
    }

    public function delete(User $user, Pledge $model): bool
    {
        return $model->student->user_id === $user->id;
    }
}
