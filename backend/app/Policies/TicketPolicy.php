<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    /**
     * Admins bypass all authorization checks.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole('Admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->hasRole('Support')) {
            return $this->handlesDepartment($user, $ticket);
        }

        return $user->id === $ticket->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('Support') && $this->handlesDepartment($user, $ticket);
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return false;
    }

    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->hasRole('Support') && $this->handlesDepartment($user, $ticket);
    }

    private function handlesDepartment(User $user, Ticket $ticket): bool
    {
        return $user->departments()->whereKey($ticket->department_id)->exists();
    }
}
