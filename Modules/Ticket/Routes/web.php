<?php

use Illuminate\Support\Facades\Route;
use Modules\Ticket\Controllers\TicketController;

Route::middleware(['auth'])->group(function () {
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{ticket}', [TicketController::class, 'show'])->name('show');
        Route::get('/{ticket}/edit', [TicketController::class, 'edit'])->name('edit');
        Route::put('/{ticket}', [TicketController::class, 'update'])->name('update');
        Route::delete('/{ticket}', [TicketController::class, 'destroy'])->name('destroy');
        
        // Ticket actions
        Route::post('/{ticket}/assign', [TicketController::class, 'assign'])->name('assign');
        Route::post('/{ticket}/status', [TicketController::class, 'updateStatus'])->name('update-status');
        Route::post('/{ticket}/reply', [TicketController::class, 'addReply'])->name('reply');
        Route::post('/{ticket}/upload', [TicketController::class, 'uploadAttachment'])->name('upload-attachment');
        Route::delete('/{ticket}/attachments/{attachmentId}', [TicketController::class, 'deleteAttachment'])->name('delete-attachment');
        
        // Attachment routes
        Route::get('/attachments/{attachmentId}/download', [TicketController::class, 'downloadAttachment'])->name('download-attachment');
        Route::get('/attachments/{attachmentId}/preview', [TicketController::class, 'previewAttachment'])->name('preview-attachment');
        
        // Search
        Route::get('/search', [TicketController::class, 'search'])->name('search');
        
        // User specific tickets
        Route::get('/my-tickets', [TicketController::class, 'myTickets'])->name('my');
        Route::get('/assigned-tickets', [TicketController::class, 'assignedTickets'])->name('assigned');
    });
});

// API routes for department staff
Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::get('/department-staff/{department}', [TicketController::class, 'getDepartmentStaff']);
});
