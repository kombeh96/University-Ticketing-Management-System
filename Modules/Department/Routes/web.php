<?php

use Illuminate\Support\Facades\Route;
use Modules\Department\Controllers\DepartmentController;

// Temporarily disabled to use unified admin system
// Route::middleware(['auth', 'permission:departments.view'])->group(function () {
//     Route::prefix('departments')->name('departments.')->group(function () {
//         Route::get('/', [DepartmentController::class, 'index'])->name('index');
//         Route::get('/create', [DepartmentController::class, 'create'])->name('create');
//         Route::post('/', [DepartmentController::class, 'store'])->name('store');
//         Route::get('/{department}', [DepartmentController::class, 'show'])->name('show');
//         Route::get('/{department}/edit', [DepartmentController::class, 'edit'])->name('edit');
//         Route::put('/{department}', [DepartmentController::class, 'update'])->name('update');
//         Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
//         Route::post('/{department}/assign-manager', [DepartmentController::class, 'assignManager'])->name('assign-manager');
//         Route::post('/{department}/remove-manager', [DepartmentController::class, 'removeManager'])->name('remove-manager');
//         Route::get('/{department}/users', [DepartmentController::class, 'getUsers'])->name('users');
//         Route::get('/search', [DepartmentController::class, 'search'])->name('search');
//     });
// });
