<?php

namespace Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Repositories\RoleRepository;
use Modules\Auth\Requests\UserStoreRequest;
use Modules\Auth\Requests\UserUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Auth\Models\User;

class UserController extends Controller
{
    protected $authService;
    protected $roleRepository;

    public function __construct(
        AuthService $authService,
        RoleRepository $roleRepository
    ) {
        $this->authService = $authService;
        $this->roleRepository = $roleRepository;
        $this->middleware('auth');
        $this->middleware('permission:manage-users')->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $users = $this->authService->userRepository->paginate(15);
        $roles = $this->roleRepository->getActiveRoles();
        
        return view('auth::users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = $this->roleRepository->getActiveRoles();
        return view('auth::users.create', compact('roles'));
    }

    public function store(UserStoreRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());
        
        if ($request->has('roles')) {
            foreach ($request->roles as $roleName) {
                $this->authService->assignRole($user, $roleName);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'user' => $user->load('roles')
        ]);
    }

    public function show(User $user)
    {
        $user->load(['roles', 'department', 'tickets']);
        return view('auth::users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $user->load('roles');
        $roles = $this->roleRepository->getActiveRoles();
        return view('auth::users.edit', compact('user', 'roles'));
    }

    public function update(UserUpdateRequest $request, User $user): JsonResponse
    {
        $validated = $request->validated();
        $updatedUser = $this->authService->updateUserProfile($user, $validated);
        
        if ($request->has('roles')) {
            // Remove all existing roles
            $user->roles()->detach();
            
            // Assign new roles
            foreach ($request->roles as $roleName) {
                $this->authService->assignRole($updatedUser, $roleName);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'user' => $updatedUser->load('roles')
        ]);
    }

    public function destroy(User $user): JsonResponse
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account'
            ], 403);
        }

        $this->authService->userRepository->delete($user->id);

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    public function assignRole(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name'
        ]);

        $success = $this->authService->assignRole($user, $request->role);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Role assigned successfully' : 'Failed to assign role'
        ]);
    }

    public function removeRole(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'role' => 'required|string|exists:roles,name'
        ]);

        $success = $this->authService->removeRole($user, $request->role);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Role removed successfully' : 'Failed to remove role'
        ]);
    }
}
