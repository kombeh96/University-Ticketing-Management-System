<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Auth\Models\User;
use Modules\Auth\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        $userType = $request->get('user_type', '');
        $department = $request->get('department', '');
        $status = $request->get('status', '');
        
        $query = User::with('roles');
        
        // Apply search filters
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('student_id', 'LIKE', "%{$search}%")
                  ->orWhere('employee_id', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }
        
        // Apply user type filter
        if (!empty($userType)) {
            $query->where('user_type', $userType);
        }
        
        // Apply department filter
        if (!empty($department)) {
            $query->where('department', 'LIKE', "%{$department}%");
        }
        
        // Apply status filter
        if (!empty($status)) {
            $query->where('is_active', $status === 'active' ? 1 : 0);
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.users.index', compact('users', 'search', 'userType', 'department', 'status'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type' => 'required|string|in:student,staff,faculty,admin,super_admin,director',
            'student_id' => 'nullable|string|max:50',
            'employee_id' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'employment_status' => 'nullable|string|in:active,inactive,terminated,retired',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'user_type' => $validated['user_type'],
            'is_active' => true,
        ];

        // Add optional fields if provided
        if (!empty($validated['student_id'])) {
            $userData['student_id'] = $validated['student_id'];
        }
        if (!empty($validated['employee_id'])) {
            $userData['employee_id'] = $validated['employee_id'];
        }
        if (!empty($validated['phone'])) {
            $userData['phone'] = $validated['phone'];
        }
        if (!empty($validated['department'])) {
            $userData['department'] = $validated['department'];
        }
        if (!empty($validated['position'])) {
            $userData['position'] = $validated['position'];
        }
        if (!empty($validated['hire_date'])) {
            $userData['hire_date'] = $validated['hire_date'];
        }
        if (!empty($validated['employment_status'])) {
            $userData['employment_status'] = $validated['employment_status'];
        }

        $user = User::create($userData);

        $user->roles()->sync($validated['roles']);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    public function show($id)
    {
        $user = User::with('roles')->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8|confirmed',
            'user_type' => 'required|string|in:student,staff,faculty,admin,super_admin,director',
            'student_id' => 'nullable|string|max:50',
            'employee_id' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'employment_status' => 'nullable|string|in:active,inactive,terminated,retired',
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'user_type' => $validated['user_type'],
        ];

        // Add optional fields if provided
        if (!empty($validated['student_id'])) {
            $userData['student_id'] = $validated['student_id'];
        }
        if (!empty($validated['employee_id'])) {
            $userData['employee_id'] = $validated['employee_id'];
        }
        if (!empty($validated['phone'])) {
            $userData['phone'] = $validated['phone'];
        }
        if (!empty($validated['department'])) {
            $userData['department'] = $validated['department'];
        }
        if (!empty($validated['position'])) {
            $userData['position'] = $validated['position'];
        }
        if (!empty($validated['hire_date'])) {
            $userData['hire_date'] = $validated['hire_date'];
        }
        if (!empty($validated['employment_status'])) {
            $userData['employment_status'] = $validated['employment_status'];
        }

        $user->update($userData);

        if (!empty($validated['password'])) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        $user->roles()->sync($validated['roles']);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting super admin or self
        if ($user->isSuperAdmin() || $user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete this user!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }
}
