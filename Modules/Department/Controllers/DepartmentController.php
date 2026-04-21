<?php

namespace Modules\Department\Controllers;

use App\Http\Controllers\Controller;
use Modules\Department\Services\DepartmentService;
use Modules\Department\Requests\DepartmentStoreRequest;
use Modules\Department\Requests\DepartmentUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Department\Models\Department;

class DepartmentController extends Controller
{
    protected $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $departments = $this->departmentService->departmentRepository->getWithTicketStats();
        return view('department::index', compact('departments'));
    }

    public function create()
    {
        return view('department::create');
    }

    public function store(DepartmentStoreRequest $request): JsonResponse
    {
        $department = $this->departmentService->createDepartment($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Department created successfully',
            'department' => $department->load('manager')
        ]);
    }

    public function show(Department $department)
    {
        $department->load(['manager', 'users' => function ($query) {
            $query->with('roles');
        }]);
        
        $stats = $this->departmentService->getDepartmentStats($department->id);
        
        return view('department::show', compact('department', 'stats'));
    }

    public function edit(Department $department)
    {
        $department->load('manager');
        return view('department::edit', compact('department'));
    }

    public function update(DepartmentUpdateRequest $request, Department $department): JsonResponse
    {
        $updatedDepartment = $this->departmentService->updateDepartment($department->id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Department updated successfully',
            'department' => $updatedDepartment->load('manager')
        ]);
    }

    public function destroy(Department $department): JsonResponse
    {
        if ($department->tickets()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete department with existing tickets'
            ], 400);
        }

        $this->departmentService->deleteDepartment($department->id);

        return response()->json([
            'success' => true,
            'message' => 'Department deleted successfully'
        ]);
    }

    public function assignManager(Request $request, Department $department): JsonResponse
    {
        $request->validate([
            'manager_id' => 'required|exists:users,id'
        ]);

        $success = $this->departmentService->assignManager($department, $request->manager_id);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Manager assigned successfully' : 'Failed to assign manager'
        ]);
    }

    public function removeManager(Department $department): JsonResponse
    {
        $success = $this->departmentService->removeManager($department);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Manager removed successfully' : 'Failed to remove manager'
        ]);
    }

    public function getUsers(Department $department): JsonResponse
    {
        $users = $this->departmentService->departmentRepository->getDepartmentUsers($department->id);

        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2'
        ]);

        $departments = $this->departmentService->searchDepartments($request->term);

        return response()->json([
            'success' => true,
            'departments' => $departments
        ]);
    }
}
