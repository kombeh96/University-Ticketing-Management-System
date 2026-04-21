<?php

use Illuminate\Support\Facades\Route;
use Modules\Communication\Controllers\NotificationController;

Route::middleware(['auth'])->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/unread', [NotificationController::class, 'unread'])->name('unread');
    Route::post('/{id}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::delete('/{id}', [NotificationController::class, 'delete'])->name('delete');
    Route::delete('/', [NotificationController::class, 'deleteAll'])->name('delete-all');
    Route::get('/count', [NotificationController::class, 'count'])->name('count');
    Route::get('/search', [NotificationController::class, 'search'])->name('search');
    Route::get('/stats', [NotificationController::class, 'stats'])->name('stats');
});
