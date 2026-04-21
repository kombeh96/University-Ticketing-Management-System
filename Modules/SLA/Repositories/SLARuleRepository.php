<?php

namespace Modules\SLA\Repositories;

use Modules\SLA\Models\SLARule;
use Illuminate\Database\Eloquent\Collection;

class SLARuleRepository
{
    protected $model;

    public function __construct(SLARule $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with(['department', 'category'])->get();
    }

    public function find(int $id): ?SLARule
    {
        return $this->model->with(['department', 'category'])->find($id);
    }

    public function create(array $data): SLARule
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): SLARule
    {
        $rule = $this->find($id);
        $rule->update($data);
        return $rule;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getActive(): Collection
    {
        return $this->model->active()
            ->with(['department', 'category'])
            ->orderBy('department_id')
            ->orderBy('priority')
            ->orderBy('escalation_level')
            ->get();
    }

    public function findApplicableRule(int $departmentId, int $categoryId, string $priority): ?SLARule
    {
        return $this->model->active()
            ->where('department_id', $departmentId)
            ->where('category_id', $categoryId)
            ->where('priority', $priority)
            ->with(['department', 'category'])
            ->first();
    }

    public function findDepartmentPriorityRule(int $departmentId, string $priority): ?SLARule
    {
        return $this->model->active()
            ->where('department_id', $departmentId)
            ->where('priority', $priority)
            ->whereNull('category_id')
            ->with(['department'])
            ->first();
    }

    public function findPriorityRule(string $priority): ?SLARule
    {
        return $this->model->active()
            ->where('priority', $priority)
            ->whereNull('department_id')
            ->whereNull('category_id')
            ->first();
    }

    public function findEscalationRule(int $departmentId, int $categoryId, string $priority, string $escalationLevel): ?SLARule
    {
        return $this->model->active()
            ->where('department_id', $departmentId)
            ->where('category_id', $categoryId)
            ->where('priority', $priority)
            ->where('escalation_level', $escalationLevel)
            ->first();
    }

    public function getByDepartment(int $departmentId): Collection
    {
        return $this->model->active()
            ->byDepartment($departmentId)
            ->with(['category'])
            ->orderBy('priority')
            ->orderBy('escalation_level')
            ->get();
    }

    public function getByCategory(int $categoryId): Collection
    {
        return $this->model->active()
            ->byCategory($categoryId)
            ->with(['department'])
            ->orderBy('priority')
            ->orderBy('escalation_level')
            ->get();
    }

    public function getByPriority(string $priority): Collection
    {
        return $this->model->active()
            ->byPriority($priority)
            ->with(['department', 'category'])
            ->orderBy('department_id')
            ->orderBy('escalation_level')
            ->get();
    }

    public function getFiltered(array $filters = []): Collection
    {
        $query = $this->model->with(['department', 'category']);

        if (isset($filters['department_id'])) {
            $query->byDepartment($filters['department_id']);
        }

        if (isset($filters['category_id'])) {
            $query->byCategory($filters['category_id']);
        }

        if (isset($filters['priority'])) {
            $query->byPriority($filters['priority']);
        }

        if (isset($filters['escalation_level'])) {
            $query->where('escalation_level', $filters['escalation_level']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        return $query->orderBy('department_id')
            ->orderBy('priority')
            ->orderBy('escalation_level')
            ->get();
    }

    public function getRulesWithStats(): Collection
    {
        return $this->model->active()
            ->with(['department', 'category'])
            ->withCount(['tickets' => function ($query) {
                $query->whereNotIn('status', ['resolved', 'closed']);
            }])
            ->orderBy('department_id')
            ->orderBy('priority')
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model->where('name', 'like', "%{$term}%")
            ->orWhereHas('department', function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%");
            })
            ->orWhereHas('category', function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%");
            })
            ->with(['department', 'category'])
            ->get();
    }

    public function getEscalationLevels(): array
    {
        return [
            'level_1' => 'Level 1 - Initial Response',
            'level_2' => 'Level 2 - Escalated',
            'level_3' => 'Level 3 - Critical Escalation',
        ];
    }

    public function getPriorities(): array
    {
        return [
            'low' => 'Low Priority',
            'medium' => 'Medium Priority',
            'high' => 'High Priority',
            'urgent' => 'Urgent Priority',
        ];
    }
}
