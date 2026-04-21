<?php

namespace Modules\Department\Services;

use Modules\Department\Models\Department;
use Modules\Department\Repositories\DepartmentRepository;
use Modules\Auth\Repositories\UserRepository;

class DepartmentService
{
    protected $departmentRepository;
    protected $userRepository;

    public function __construct(
        DepartmentRepository $departmentRepository,
        UserRepository $userRepository
    ) {
        $this->departmentRepository = $departmentRepository;
        $this->userRepository = $userRepository;
    }

    public function createDepartment(array $data): Department
    {
        $department = $this->departmentRepository->create($data);

        // Assign manager if provided
        if (isset($data['manager_id']) && $data['manager_id']) {
            $this->assignManager($department, $data['manager_id']);
        }

        return $department;
    }

    public function updateDepartment(int $id, array $data): Department
    {
        $department = $this->departmentRepository->update($id, $data);

        // Update manager assignment
        if (isset($data['manager_id'])) {
            $this->assignManager($department, $data['manager_id']);
        }

        return $department;
    }

    public function deleteDepartment(int $id): bool
    {
        return $this->departmentRepository->delete($id);
    }

    public function assignManager(Department $department, int $managerId): bool
    {
        $manager = $this->userRepository->find($managerId);
        
        if (!$manager) {
            return false;
        }

        // Remove previous manager assignment if exists
        if ($department->manager_id) {
            $previousManager = $this->userRepository->find($department->manager_id);
            if ($previousManager && $previousManager->hasRole('department_manager')) {
                $this->userRepository->removeRole($previousManager, 'department_manager');
            }
        }

        // Assign new manager
        $this->userRepository->assignRole($manager, 'department_manager');
        
        return $this->departmentRepository->update($department->id, [
            'manager_id' => $managerId
        ]);
    }

    public function removeManager(Department $department): bool
    {
        if (!$department->manager_id) {
            return true;
        }

        $manager = $this->userRepository->find($department->manager_id);
        if ($manager) {
            $this->userRepository->removeRole($manager, 'department_manager');
        }

        return $this->departmentRepository->update($department->id, [
            'manager_id' => null
        ]);
    }

    public function getDepartmentStats(int $departmentId): array
    {
        $department = $this->departmentRepository->find($departmentId);
        
        if (!$department) {
            return [];
        }

        return [
            'total_users' => $department->users()->count(),
            'active_users' => $department->active_users_count,
            'total_tickets' => $department->tickets()->count(),
            'open_tickets' => $department->open_tickets_count,
            'resolved_tickets' => $department->tickets()->where('status', 'resolved')->count(),
        ];
    }

    public function getActiveDepartments()
    {
        return $this->departmentRepository->getActive();
    }

    public function searchDepartments(string $term)
    {
        return $this->departmentRepository->search($term);
    }

    public function getDepartmentWithUsers(int $departmentId): ?Department
    {
        return $this->departmentRepository->findWithUsers($departmentId);
    }
}
