<?php

namespace Modules\Ticket\Policies;

use Modules\Ticket\Models\Ticket;
use Modules\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class TicketPolicy
{
    public function viewAny(User $user): Response
    {
        return $user->hasPermission('view-all-tickets') || 
               $user->hasPermission('view-assigned-tickets') ||
               $user->hasPermission('view-own-tickets')
            ? Response::allow()
            : Response::deny('You do not have permission to view tickets.');
    }

    public function view(User $user, Ticket $ticket): Response
    {
        if ($user->hasPermission('view-all-tickets')) {
            return Response::allow();
        }

        if ($user->hasPermission('view-assigned-tickets') && $ticket->assigned_to === $user->id) {
            return Response::allow();
        }

        if ($user->hasPermission('view-own-tickets') && $ticket->user_id === $user->id) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to view this ticket.');
    }

    public function create(User $user): Response
    {
        return $user->hasPermission('create-tickets')
            ? Response::allow()
            : Response::deny('You do not have permission to create tickets.');
    }

    public function update(User $user, Ticket $ticket): Response
    {
        if ($user->hasPermission('manage-tickets')) {
            return Response::allow();
        }

        if ($ticket->user_id === $user->id && $user->hasPermission('edit-own-tickets')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to update this ticket.');
    }

    public function delete(User $user, Ticket $ticket): Response
    {
        return $user->hasPermission('manage-tickets')
            ? Response::allow()
            : Response::deny('You do not have permission to delete tickets.');
    }

    public function assign(User $user): Response
    {
        return $user->hasPermission('assign-tickets')
            ? Response::allow()
            : Response::deny('You do not have permission to assign tickets.');
    }

    public function updateStatus(User $user): Response
    {
        return $user->hasPermission('update-ticket-status')
            ? Response::allow()
            : Response::deny('You do not have permission to update ticket status.');
    }

    public function reply(User $user, Ticket $ticket): Response
    {
        if ($user->hasPermission('view-all-tickets')) {
            return Response::allow();
        }

        if ($ticket->assigned_to === $user->id && $user->hasPermission('view-assigned-tickets')) {
            return Response::allow();
        }

        if ($ticket->user_id === $user->id && $user->hasPermission('view-own-tickets')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to reply to this ticket.');
    }

    public function addAttachment(User $user, Ticket $ticket): Response
    {
        return $this->reply($user, $ticket);
    }

    public function deleteAttachment(User $user, Ticket $ticket): Response
    {
        if ($user->hasPermission('manage-tickets')) {
            return Response::allow();
        }

        return Response::deny('You do not have permission to delete attachments.');
    }
}
