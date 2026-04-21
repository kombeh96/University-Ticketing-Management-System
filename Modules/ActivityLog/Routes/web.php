<?php

use Illuminate\Support\Facades\Route;
use Modules\ActivityLog\Controllers\ActivityLogController;

Route::middleware(['auth', 'permission:view-activity-logs'])->prefix('activity-logs')->name('activity-logs.')->group(function () {
    Route::get('/', [ActivityLogController::class, 'index'])->name('index');
    Route::get('/{id}', [ActivityLogController::class, 'show'])->name('show');
    Route::get('/user/{userId}', [ActivityLogController::class, 'userActivity'])->name('user-activity');
    Route::get('/ticket/{ticketId}', [ActivityLogController::class, 'ticketActivity'])->name('ticket-activity');
    Route::get('/search', [ActivityLogController::class, 'search'])->name('search');
    Route::get('/stats', [ActivityLogController::class, 'stats'])->name('stats');
    Route::get('/export', [ActivityLogController::class, 'export'])->name('export');
    
    // Admin only routes
    Route::middleware('permission:manage-activity-logs')->group(function () {
        Route::delete('/{id}', [ActivityLogController::class, 'delete'])->name('delete');
        Route::post('/cleanup', [ActivityLogController::class, 'cleanup'])->name('cleanup');
    });
});
