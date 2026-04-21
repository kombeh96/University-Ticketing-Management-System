<?php

namespace Modules\Auth\Services;

use Modules\Auth\Models\User;
use Modules\Auth\Repositories\UserRepository;
use Modules\Auth\Repositories\RoleRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    protected $userRepository;
    protected $roleRepository;

    public function __construct(
        UserRepository $userRepository,
        RoleRepository $roleRepository
    ) {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
    }

    public function register(array $data): User
    {
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'department_id' => $data['department_id'] ?? null,
            'phone' => $data['phone'] ?? null,
        ]);

        // Assign default role
        $defaultRole = $this->roleRepository->findByName('student');
        if ($defaultRole) {
            $user->roles()->attach($defaultRole->id);
        }

        return $user;
    }

    public function login(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }

    public function logout(): void
    {
        Auth::logout();
    }

    public function assignRole(User $user, string $roleName): bool
    {
        $role = $this->roleRepository->findByName($roleName);
        if (!$role) {
            return false;
        }

        $user->roles()->syncWithoutDetaching([$role->id]);
        return true;
    }

    public function removeRole(User $user, string $roleName): bool
    {
        $role = $this->roleRepository->findByName($roleName);
        if (!$role) {
            return false;
        }

        $user->roles()->detach($role->id);
        return true;
    }

    public function updateLastLogin(User $user, string $ipAddress): void
    {
        $this->userRepository->update($user->id, [
            'last_login_at' => now(),
            'last_login_ip' => $ipAddress,
        ]);
    }

    public function getUsersByRole(string $roleName): \Illuminate\Database\Eloquent\Collection
    {
        return $this->userRepository->getUsersByRole($roleName);
    }

    public function getActiveUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->userRepository->getActiveUsers();
    }

    public function updateUserProfile(User $user, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($user->id, $data);
    }
}
