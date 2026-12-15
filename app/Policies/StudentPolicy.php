<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function view(User $user, Student $model): bool
    {
        return $model->user_id === $user->id;
    }

    public function update(User $user, Student $model): bool
    {
        return $model->user_id === $user->id;
    }

    public function delete(User $user, Student $model): bool
    {
        return $model->user_id === $user->id;
    }
}
