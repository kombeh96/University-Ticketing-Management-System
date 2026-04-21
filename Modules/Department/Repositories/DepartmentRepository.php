<?php

namespace Modules\Department\Repositories;

use Modules\Department\Models\Department;
use Illuminate\Database\Eloquent\Collection;

class DepartmentRepository
{
    protected $model;

    public function __construct(Department $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with(['manager', 'users'])->get();
    }

    public function find(int $id): ?Department
    {
        return $this->model->with(['manager', 'users', 'tickets'])->find($id);
    }

    public function findWithUsers(int $id): ?Department
    {
        return $this->model->with(['users' => function ($query) {
            $query->with('roles');
        }])->find($id);
    }

    public function findByCode(string $code): ?Department
    {
        return $this->model->where('code', $code)->first();
    }

    public function create(array $data): Department
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Department
    {
        $department = $this->find($id);
        $department->update($data);
        return $department;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getActive(): Collection
    {
        return $this->model->active()
            ->with(['manager', 'users'])
            ->orderBy('name')
            ->get();
    }

    public function getWithTicketStats(): Collection
    {
        return $this->model->active()
            ->with(['manager', 'users'])
            ->withCount(['tickets', 'tickets as open_tickets_count' => function ($query) {
                $query->whereIn('status', ['open', 'assigned', 'in_progress']);
            }])
            ->orderBy('name')
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model->where('name', 'like', "%{$term}%")
            ->orWhere('code', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%")
            ->with(['manager', 'users'])
            ->get();
    }

    public function paginate(int $perPage = 15)
    {
        return $this->model->with(['manager', 'users'])
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function getDepartmentUsers(int $departmentId): Collection
    {
        $department = $this->find($departmentId);
        return $department ? $department->users()->with('roles')->get() : collect();
    }

    public function getDepartmentTickets(int $departmentId, int $perPage = 15)
    {
        $department = $this->find($departmentId);
        if (!$department) {
            return collect();
        }

        return $department->tickets()
            ->with(['user', 'assignedTo', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
