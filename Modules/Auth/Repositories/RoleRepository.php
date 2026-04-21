<?php

namespace Modules\Auth\Repositories;

use Modules\Auth\Models\Role;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository
{
    protected $model;

    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with('permissions')->get();
    }

    public function find(int $id): ?Role
    {
        return $this->model->with('permissions')->find($id);
    }

    public function findByName(string $name): ?Role
    {
        return $this->model->where('name', $name)->first();
    }

    public function create(array $data): Role
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Role
    {
        $role = $this->find($id);
        $role->update($data);
        return $role;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getActiveRoles(): Collection
    {
        return $this->model->where('is_active', true)
            ->orderBy('level', 'asc')
            ->get();
    }

    public function assignPermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->find($roleId);
        $role->permissions()->sync($permissionIds);
    }

    public function removePermissions(int $roleId, array $permissionIds): void
    {
        $role = $this->find($roleId);
        $role->permissions()->detach($permissionIds);
    }
}
