<?php

use Illuminate\Support\Facades\Route;
use Modules\SLA\Controllers\SLAController;

Route::middleware(['auth', 'permission:manage-sla'])->prefix('sla')->name('sla.')->group(function () {
    Route::get('/', [SLAController::class, 'index'])->name('index');
    Route::get('/create', [SLAController::class, 'create'])->name('create');
    Route::post('/', [SLAController::class, 'store'])->name('store');
    Route::get('/{rule}', [SLAController::class, 'show'])->name('show');
    Route::get('/{rule}/edit', [SLAController::class, 'edit'])->name('edit');
    Route::put('/{rule}', [SLAController::class, 'update'])->name('update');
    Route::delete('/{rule}', [SLAController::class, 'destroy'])->name('destroy');
    
    // Reports and analytics
    Route::get('/report', [SLAController::class, 'report'])->name('report');
    Route::get('/breaches', [SLAController::class, 'breaches'])->name('breaches');
    Route::get('/compliance', [SLAController::class, 'compliance'])->name('compliance');
    Route::get('/department/{departmentId}/stats', [SLAController::class, 'departmentStats'])->name('department-stats');
    
    // Actions
    Route::post('/ticket/{ticketId}/escalate', [SLAController::class, 'escalate'])->name('escalate-ticket');
    Route::get('/search', [SLAController::class, 'search'])->name('search');
});
