<?php

namespace App\Policies;

use App\Models\User;

class TicketPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }
    public function create(\App\Models\User $user): bool { return in_array($user->role, ['admin', 'client']); }
public function update(\App\Models\User $user): bool { return $user->role !== 'client'; }
    public function delete(\App\Models\User $user): bool
    {
        return $user->isAdmin();
    }
    public function deleteAny(\App\Models\User $user): bool
    {
        return $user->isAdmin();
    }
}
