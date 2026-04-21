<?php

namespace Modules\Auth\Policies;

use Modules\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    public function viewAny(User $user): Response
    {
        return $user->hasPermission('view-users')
            ? Response::allow()
            : Response::deny('You do not have permission to view users.');
    }

    public function view(User $user, User $model): Response
    {
        if ($user->id === $model->id) {
            return Response::allow();
        }

        return $user->hasPermission('view-users')
            ? Response::allow()
            : Response::deny('You do not have permission to view this user.');
    }

    public function create(User $user): Response
    {
        return $user->hasPermission('manage-users')
            ? Response::allow()
            : Response::deny('You do not have permission to create users.');
    }

    public function update(User $user, User $model): Response
    {
        if ($user->id === $model->id) {
            return Response::allow();
        }

        return $user->hasPermission('manage-users')
            ? Response::allow()
            : Response::deny('You do not have permission to update this user.');
    }

    public function delete(User $user, User $model): Response
    {
        if ($user->id === $model->id) {
            return Response::deny('You cannot delete your own account.');
        }

        return $user->hasPermission('manage-users')
            ? Response::allow()
            : Response::deny('You do not have permission to delete users.');
    }

    public function assignRoles(User $user): Response
    {
        return $user->hasPermission('manage-roles')
            ? Response::allow()
            : Response::deny('You do not have permission to manage roles.');
    }

    public function manageUsers(User $user): Response
    {
        return $user->hasPermission('manage-users')
            ? Response::allow()
            : Response::deny('You do not have permission to manage users.');
    }
}
