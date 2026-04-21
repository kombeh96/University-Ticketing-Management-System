<?php

namespace Modules\Department\Policies;

use Modules\Department\Models\Department;
use Modules\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class DepartmentPolicy
{
    public function viewAny(User $user): Response
    {
        return $user->hasPermission('view-departments')
            ? Response::allow()
            : Response::deny('You do not have permission to view departments.');
    }

    public function view(User $user, Department $department): Response
    {
        return $user->hasPermission('view-departments') || 
               ($user->department_id === $department->id && $user->hasPermission('view-own-department'))
            ? Response::allow()
            : Response::deny('You do not have permission to view this department.');
    }

    public function create(User $user): Response
    {
        return $user->hasPermission('manage-departments')
            ? Response::allow()
            : Response::deny('You do not have permission to create departments.');
    }

    public function update(User $user, Department $department): Response
    {
        return $user->hasPermission('manage-departments') ||
               ($user->department_id === $department->id && $user->hasPermission('manage-own-department'))
            ? Response::allow()
            : Response::deny('You do not have permission to update this department.');
    }

    public function delete(User $user, Department $department): Response
    {
        return $user->hasPermission('manage-departments')
            ? Response::allow()
            : Response::deny('You do not have permission to delete departments.');
    }

    public function assignManager(User $user): Response
    {
        return $user->hasPermission('manage-departments')
            ? Response::allow()
            : Response::deny('You do not have permission to assign department managers.');
    }

    public function manageUsers(User $user, Department $department): Response
    {
        return $user->hasPermission('manage-departments') ||
               ($user->department_id === $department->id && $user->hasPermission('manage-department-users'))
            ? Response::allow()
            : Response::deny('You do not have permission to manage department users.');
    }
}
