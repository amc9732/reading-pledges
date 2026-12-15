<?php

namespace App\Policies;

use App\Models\ReadingLog;
use App\Models\User;

class ReadingLogPolicy
{
    public function update(User $user, ReadingLog $model): bool
    {
        return $model->student->user_id === $user->id;
    }

    public function delete(User $user, ReadingLog $model): bool
    {
        return $model->student->user_id === $user->id;
    }
}
