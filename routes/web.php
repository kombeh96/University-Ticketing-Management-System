<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'permission:dashboard.view'])
    ->name('dashboard');

Route::middleware(['auth', 'audit'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
    
        Route::post('/email/verification-notification', [\App\Http\Controllers\ProfileController::class, 'sendVerification'])->name('verification.send');
    
    // Notification routes
    Route::get('/notifications', [\Modules\Communication\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [\Modules\Communication\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/unread', [\Modules\Communication\Controllers\NotificationController::class, 'unread'])->name('notifications.unread');
    Route::get('/notifications/count', [\Modules\Communication\Controllers\NotificationController::class, 'count'])->name('notifications.count');
    Route::post('/notifications/mark-all-read', [\Modules\Communication\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    
    // Ticket routes
    Route::middleware(['auth', 'audit'])->prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [\Modules\Ticket\Controllers\TicketController::class, 'index'])
            ->middleware('permission:tickets.view')
            ->name('index');
        Route::get('/create', [\Modules\Ticket\Controllers\TicketController::class, 'create'])
            ->middleware('permission:tickets.create')
            ->name('create');
        Route::post('/', [\Modules\Ticket\Controllers\TicketController::class, 'store'])
            ->middleware('permission:tickets.create')
            ->name('store');
        
        // User specific tickets (must come before {ticket} parameter)
        Route::get('/my-tickets', [\Modules\Ticket\Controllers\TicketController::class, 'myTickets'])->name('my');
        Route::get('/my', [\Modules\Ticket\Controllers\TicketController::class, 'myTickets'])->name('my.alternative');
        Route::get('/assigned-tickets', [\Modules\Ticket\Controllers\TicketController::class, 'assignedTickets'])->name('assigned');
        
        Route::get('/{ticket}', [\Modules\Ticket\Controllers\TicketController::class, 'show'])
            ->middleware('permission:tickets.view')
            ->where('ticket', '[0-9]+')
            ->name('show');
        Route::get('/{ticket}/edit', [\Modules\Ticket\Controllers\TicketController::class, 'edit'])
            ->middleware('permission:tickets.edit')
            ->where('ticket', '[0-9]+')
            ->name('edit');
        Route::put('/{ticket}', [\Modules\Ticket\Controllers\TicketController::class, 'update'])
            ->middleware('permission:tickets.edit')
            ->where('ticket', '[0-9]+')
            ->name('update');
        Route::delete('/{ticket}', [\Modules\Ticket\Controllers\TicketController::class, 'destroy'])
            ->middleware('permission:manage-tickets')
            ->where('ticket', '[0-9]+')
            ->name('destroy');
        
        // Ticket actions
        Route::post('/{ticket}/assign', [\Modules\Ticket\Controllers\TicketController::class, 'assign'])
            ->where('ticket', '[0-9]+')
            ->name('assign');
        Route::get('/get-department-staff/{department}', [\Modules\Ticket\Controllers\TicketController::class, 'getDepartmentStaff'])
            ->name('get-department-staff');
        Route::post('/{ticket}/status', [\Modules\Ticket\Controllers\TicketController::class, 'updateStatus'])
            ->where('ticket', '[0-9]+')
            ->name('update-status');
        Route::post('/{ticket}/reply', [\Modules\Ticket\Controllers\TicketController::class, 'addReply'])
            ->where('ticket', '[0-9]+')
            ->name('reply');
        Route::get('/{ticket}/replies/latest', [\Modules\Ticket\Controllers\TicketController::class, 'getLatestReplies'])
            ->where('ticket', '[0-9]+')
            ->name('replies.latest');
        Route::post('/{ticket}/upload', [\Modules\Ticket\Controllers\TicketController::class, 'uploadAttachment'])
            ->where('ticket', '[0-9]+')
            ->name('upload-attachment');
        Route::delete('/{ticket}/attachments/{attachmentId}', [\Modules\Ticket\Controllers\TicketController::class, 'deleteAttachment'])
            ->where('ticket', '[0-9]+')
            ->name('delete-attachment');
        
    });

    // SLA Dashboard Routes
    Route::prefix('sla-dashboard')->name('sla-dashboard.')->group(function () {
        Route::get('/', [\Modules\Ticket\Controllers\SlaDashboardController::class, 'index'])->name('index');
        Route::get('/overview', [\Modules\Ticket\Controllers\SlaDashboardController::class, 'getOverview'])->name('overview');
        Route::get('/alerts', [\Modules\Ticket\Controllers\SlaDashboardController::class, 'getAlerts'])->name('alerts');
        Route::get('/export', [\Modules\Ticket\Controllers\SlaDashboardController::class, 'exportReport'])->name('export');
    });

    // AI Routing routes (Super Admin only)
    Route::middleware(['auth'])->prefix('ai-routing')->name('ai-routing.')->group(function () {
        Route::get('/dashboard', [\Modules\Ticket\Controllers\AIRoutingController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/stats', [\Modules\Ticket\Controllers\AIRoutingController::class, 'stats'])
            ->name('stats');
        Route::post('/route-unassigned', [\Modules\Ticket\Controllers\AIRoutingController::class, 'routeUnassignedTickets'])
            ->name('route-unassigned');
        Route::post('/test', [\Modules\Ticket\Controllers\AIRoutingController::class, 'testRouting'])
            ->name('test');
    });

    // Analytics routes (Admin and Super Admin only)
    Route::middleware(['auth'])->prefix('analytics')->name('analytics.')->group(function () {
        Route::get('/dashboard', [\Modules\Analytics\Controllers\AnalyticsController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/core-metrics', [\Modules\Analytics\Controllers\AnalyticsController::class, 'coreMetrics'])
            ->name('core-metrics');
        Route::get('/department-performance', [\Modules\Analytics\Controllers\AnalyticsController::class, 'departmentPerformance'])
            ->name('department-performance');
        Route::get('/tickets-over-time', [\Modules\Analytics\Controllers\AnalyticsController::class, 'ticketsOverTime'])
            ->name('tickets-over-time');
        Route::get('/tickets-by-department', [\Modules\Analytics\Controllers\AnalyticsController::class, 'ticketsByDepartment'])
            ->name('tickets-by-department');
        Route::get('/tickets-by-category', [\Modules\Analytics\Controllers\AnalyticsController::class, 'ticketsByCategory'])
            ->name('tickets-by-category');
        Route::get('/sla-monitoring', [\Modules\Analytics\Controllers\AnalyticsController::class, 'slaMonitoring'])
            ->name('sla-monitoring');
        Route::get('/staff-performance', [\Modules\Analytics\Controllers\AnalyticsController::class, 'staffPerformance'])
            ->name('staff-performance');
        Route::get('/priority-distribution', [\Modules\Analytics\Controllers\AnalyticsController::class, 'priorityDistribution'])
            ->name('priority-distribution');
        Route::get('/ai-routing-stats', [\Modules\Analytics\Controllers\AnalyticsController::class, 'aiRoutingStats'])
            ->name('ai-routing-stats');

        // Predictive Insights routes
        Route::get('/predictive/dashboard', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'dashboard'])
            ->name('predictive.dashboard');
        Route::get('/predictive/trends', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'trendDetection'])
            ->name('predictive.trends');
        Route::get('/predictive/peaks', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'peakPeriodAnalysis'])
            ->name('predictive.peaks');
        Route::get('/predictive/issues', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'commonIssuesDetection'])
            ->name('predictive.issues');
        Route::get('/predictive/volume', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'volumePrediction'])
            ->name('predictive.volume');
        Route::get('/predictive/departments', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'departmentPerformancePrediction'])
            ->name('predictive.departments');
        Route::get('/predictive/anomalies', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'anomalyDetection'])
            ->name('predictive.anomalies');
        Route::get('/predictive/comprehensive', [\Modules\Analytics\Controllers\PredictiveInsightsController::class, 'comprehensiveInsights'])
            ->name('predictive.comprehensive');
    });

    // Admin routes - Super Admin and Admin only
    Route::middleware(['auth', 'audit'])->prefix('admin')->group(function () {
        // Users routes - Admin and Super Admin only
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
        Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
        Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
        
        Route::middleware(['permission:users.edit'])->group(function () {
            Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
            Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
        });
        
        Route::middleware(['permission:users.delete'])->group(function () {
            Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
        });
        
        // Roles routes - Super Admin only
        Route::middleware(['permission:roles.view'])->group(function () {
            Route::get('/roles', [\App\Http\Controllers\Admin\RoleController::class, 'index'])->name('admin.roles.index');
        });
        
        Route::middleware(['permission:roles.create'])->group(function () {
            Route::get('/roles/create', [\App\Http\Controllers\Admin\RoleController::class, 'create'])->name('admin.roles.create');
            Route::post('/roles', [\App\Http\Controllers\Admin\RoleController::class, 'store'])->name('admin.roles.store');
        });
        
        Route::middleware(['permission:roles.edit'])->group(function () {
            Route::get('/roles/{role}/edit', [\App\Http\Controllers\Admin\RoleController::class, 'edit'])->name('admin.roles.edit');
            Route::put('/roles/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'update'])->name('admin.roles.update');
        });
        
        Route::middleware(['permission:roles.delete'])->group(function () {
            Route::delete('/roles/{role}', [\App\Http\Controllers\Admin\RoleController::class, 'destroy'])->name('admin.roles.destroy');
        });
        
        // Audit routes - Super Admin only
        Route::middleware(['permission:audit.view'])->group(function () {
            Route::get('/audit/recent-activities', [\Modules\Audit\Controllers\AuditController::class, 'getRecentActivities'])->name('audit.recent-activities');
            Route::get('/audit/activities-by-date', [\Modules\Audit\Controllers\AuditController::class, 'getActivitiesByDateRange'])->name('audit.activities-by-date');
        });
        
        // Departments routes - Admin and Super Admin only
        Route::middleware(['permission:departments.view'])->group(function () {
            Route::get('/departments', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'index'])
                ->name('admin.departments.unified.index');
            Route::get('/departments/unified/{departmentId}', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'show'])
                ->name('admin.departments.unified.show');
        });
        
        Route::middleware(['permission:departments.manage'])->group(function () {
            Route::get('/departments/create', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'create'])
                ->name('admin.departments.unified.create');
            Route::post('/departments/unified', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'store'])
                ->name('admin.departments.unified.store');
            Route::get('/departments/unified/{departmentId}/edit', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'edit'])
                ->name('admin.departments.unified.edit');
            Route::put('/departments/unified/{departmentId}', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'update'])
                ->name('admin.departments.unified.update');
            Route::delete('/departments/unified/{departmentId}', [\App\Http\Controllers\Admin\UnifiedDepartmentController::class, 'destroy'])
                ->name('admin.departments.unified.destroy');
        });
    });
    
    // Super Admin routes
    Route::middleware(['role:super_admin'])->prefix('superadmin')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\SuperAdmin\SettingsController::class, 'index'])->name('superadmin.settings.index');
        Route::post('/settings', [\App\Http\Controllers\SuperAdmin\SettingsController::class, 'update'])->name('superadmin.settings.update');
        Route::get('/audit', [\App\Http\Controllers\SuperAdmin\AuditController::class, 'index'])->name('superadmin.audit.index');
        Route::get('/reports', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'index'])
                ->name('superadmin.reports.index');
            
            Route::get('/reports/export/summary', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'exportSummary'])
                ->name('superadmin.reports.export.summary');
            
            Route::get('/reports/export/detailed', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'exportDetailed'])
                ->name('superadmin.reports.export.detailed');
            
            Route::get('/reports/export/user-roles', [\App\Http\Controllers\SuperAdmin\ReportController::class, 'exportUserRoles'])
                ->name('superadmin.reports.export.user-roles');
    });
    
    // Calendar routes (accessible to authenticated users)
    Route::middleware(['auth'])->prefix('calendar')->group(function () {
        Route::get('/', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'index'])
            ->name('calendar.index');
        
        Route::get('/events', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'getEvents'])
            ->name('calendar.events');
        
        Route::post('/events', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'store'])
            ->name('calendar.events.store');
        
        Route::put('/events/{id}', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'update'])
            ->name('calendar.events.update');
        
        Route::delete('/events/{id}', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'destroy'])
            ->name('calendar.events.destroy');
        
        Route::post('/calendars', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'createCalendar'])
            ->name('calendar.calendars.store');
        
        Route::post('/calendars/{calendarId}/sync', [\Modules\Calendar\Http\Controllers\CalendarController::class, 'syncCalendar'])
            ->name('calendar.calendars.sync');
    });
    
    Route::post('/logout', function () {
        auth()->logout();
        return redirect('/');
    })->name('logout');
});

require __DIR__.'/auth.php';
