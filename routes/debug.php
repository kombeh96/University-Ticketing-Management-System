<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/debug-dept', function () {
    $user = Auth::user();
    
    if (!$user) {
        return response()->json([
            'authenticated' => false,
            'message' => 'No user authenticated',
            'session_id' => session()->getId(),
            'session_data' => session()->all()
        ]);
    }
    
    $hasPermission = $user->hasPermission('departments.view');
    $userRole = $user->roles->first()->name ?? 'no_role';
    
    return response()->json([
        'authenticated' => true,
        'user_email' => $user->email,
        'user_role' => $userRole,
        'has_departments_view' => $hasPermission,
        'all_permissions' => $user->permissions->pluck('name')->toArray(),
        'session_id' => session()->getId(),
        'message' => $hasPermission ? 'User has department access' : 'User does NOT have department access'
    ]);
});
