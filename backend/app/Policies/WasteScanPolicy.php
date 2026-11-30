<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WasteScan;

class WasteScanPolicy
{
    public function view(User $user, WasteScan $scan): bool
    {
        return $user->is_admin || $user->id === $scan->user_id;
    }

    public function delete(User $user, WasteScan $scan): bool
    {
        return $user->is_admin || $user->id === $scan->user_id;
    }
}
