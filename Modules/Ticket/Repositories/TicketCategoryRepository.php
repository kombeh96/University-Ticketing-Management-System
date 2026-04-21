<?php

namespace Modules\Ticket\Repositories;

use Modules\Ticket\Models\TicketCategory;
use Illuminate\Database\Eloquent\Collection;

class TicketCategoryRepository
{
    protected $model;

    public function __construct(TicketCategory $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with(['department', 'tickets'])->get();
    }

    public function find(int $id): ?TicketCategory
    {
        return $this->model->with(['department', 'tickets'])->find($id);
    }

    public function create(array $data): TicketCategory
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): TicketCategory
    {
        $category = $this->find($id);
        $category->update($data);
        return $category;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getActive(): Collection
    {
        return $this->model->active()
            ->with('department')
            ->orderBy('name')
            ->get();
    }

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->model->active()
            ->inDepartment($departmentId)
            ->orderBy('name')
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model->where('name', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%")
            ->with('department')
            ->get();
    }

    public function getWithTicketStats(): Collection
    {
        return $this->model->active()
            ->with(['department'])
            ->withCount(['tickets', 'tickets as open_tickets_count' => function ($query) {
                $query->open();
            }])
            ->orderBy('name')
            ->get();
    }

    public function getPopularCategories(int $limit = 10): Collection
    {
        return $this->model->active()
            ->withCount('tickets')
            ->orderBy('tickets_count', 'desc')
            ->limit($limit)
            ->get();
    }
}
