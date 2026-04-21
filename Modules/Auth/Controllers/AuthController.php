<?php

namespace Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use Modules\Auth\Services\AuthService;
use Modules\Auth\Requests\LoginRequest;
use Modules\Auth\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
        $this->middleware('guest')->except(['logout', 'profile', 'updateProfile']);
    }

    public function showLoginForm()
    {
        return view('auth::login');
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');
        
        if ($this->authService->login($credentials)) {
            $user = Auth::user();
            $this->authService->updateLastLogin($user, $request->ip());
            
            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'user' => $user->load('roles'),
                'redirect' => route('dashboard')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function showRegistrationForm()
    {
        return view('auth::register');
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated());
        
        Auth::login($user);
        
        return response()->json([
            'success' => true,
            'message' => 'Registration successful',
            'user' => $user->load('roles'),
            'redirect' => route('dashboard')
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return response()->json([
            'success' => true,
            'message' => 'Logout successful',
            'redirect' => route('login')
        ]);
    }

    public function profile()
    {
        $user = Auth::user()->load(['roles', 'department']);
        return view('auth::profile', compact('user'));
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updatedUser = $this->authService->updateUserProfile($user, $validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'user' => $updatedUser->load('roles')
        ]);
    }
}
