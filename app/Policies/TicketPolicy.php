<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isResponsable()) {
            return $ticket->client_id === $user->client_id;
        }

        if ($user->isTechnicien()) {
            return $ticket->technician_id === $user->id;
        }

        return $ticket->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isResponsable()) {
            return $ticket->client_id === $user->client_id;
        }

        if ($user->isTechnicien()) {
            return $ticket->technician_id === $user->id;
        }

        return false;
    }

    public function delete(User $user): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
