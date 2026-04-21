<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Modules\Audit\Services\AuditService;

class AuditMiddleware
{
    protected $auditService;
    protected $exceptRoutes = [
        'login',
        'logout',
        'dashboard',
        'audit.recent-activities',
        'audit.activities-by-date',
    ];

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Only log if route is not in exceptions
        if (!$this->shouldSkipLogging($request)) {
            $this->logActivity($request, $response);
        }

        return $response;
    }

    protected function shouldSkipLogging(Request $request): bool
    {
        $routeName = $request->route()->getName() ?? 'unknown_route';
        return in_array($routeName, $this->exceptRoutes) || 
               str_starts_with($routeName, 'debugbar') ||
               $request->isMethod('GET') && str_starts_with($routeName, 'dashboard');
    }

    protected function logActivity(Request $request, $response)
    {
        $user = Auth::user();
        $routeName = $request->route()->getName() ?? 'unknown_route';
        $method = $request->method();
        $action = $this->getActionName($routeName, $method);

        // Only log specific actions (not GET requests to dashboard)
        if ($this->shouldLogAction($routeName, $method)) {
            $description = $this->getActionDescription($request, $user);
            
            // Get the user from the response for registration
            if (!$user && str_contains($routeName, 'register')) {
                // For registration, we need to get the user from the response or session
                $user = $this->getUserFromRegistration($request, $response);
            }
            
            // Get related model if applicable
            $auditable = $this->getAuditableModel($request, $response);

            $this->auditService->log($action, $description, $auditable, $user);
        }
    }

    protected function getUserFromRegistration(Request $request, $response)
    {
        // For registration, try to get the user from the session or response
        if ($response instanceof \Illuminate\Http\RedirectResponse) {
            // User was just created and redirected to login
            $email = $request->input('email');
            if ($email) {
                return \App\Models\User::where('email', $email)->first();
            }
        }
        
        return null;
    }

    protected function shouldLogAction(string $routeName, string $method): bool
    {
        // Log POST, PUT, DELETE, PATCH requests
        return in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH']) && 
               !in_array($routeName, $this->exceptRoutes);
    }

    protected function getActionName(string $routeName, string $method): string
    {
        if (str_contains($routeName, 'tickets')) {
            if ($method === 'POST') return 'ticket_created';
            if ($method === 'PUT') return 'ticket_updated';
            if ($method === 'DELETE') return 'ticket_deleted';
        }

        if (str_contains($routeName, 'users')) {
            if ($method === 'POST') return 'user_created';
            if ($method === 'PUT') return 'user_updated';
            if ($method === 'DELETE') return 'user_deleted';
        }

        if (str_contains($routeName, 'departments')) {
            if ($method === 'POST') return 'department_created';
            if ($method === 'PUT') return 'department_updated';
            if ($method === 'DELETE') return 'department_deleted';
        }

        if (str_contains($routeName, 'login') || $routeName === 'unknown_route') return 'user_login';
        if (str_contains($routeName, 'logout')) return 'user_logout';

        return 'system_action';
    }

    protected function getActionDescription(Request $request, $user): string
    {
        $routeName = $request->route()->getName() ?? 'unknown_route';
        $method = $request->method();
        $userName = $user ? $user->name : 'Unknown User';

        if (str_contains($routeName, 'tickets')) {
            if ($method === 'POST') {
                return "User {$userName} created a new ticket";
            }
            if ($method === 'PUT') {
                $ticketId = $request->route('ticket');
                return "User {$userName} updated ticket #{$ticketId}";
            }
            if ($method === 'DELETE') {
                $ticketId = $request->route('ticket');
                return "User {$userName} deleted ticket #{$ticketId}";
            }
        }

        if (str_contains($routeName, 'users')) {
            if ($method === 'POST') {
                return "User {$userName} created a new user";
            }
            if ($method === 'PUT') {
                $userId = $request->route('user');
                return "User {$userName} updated user #{$userId}";
            }
            if ($method === 'DELETE') {
                $userId = $request->route('user');
                return "User {$userName} deleted user #{$userId}";
            }
        }

        if (str_contains($routeName, 'departments')) {
            $departmentId = $request->route('departmentId');
            $departmentName = $this->getDepartmentName($departmentId);
            
            if ($method === 'POST') {
                return "User {$userName} created new department: {$departmentName}";
            }
            if ($method === 'PUT') {
                return "User {$userName} updated department: {$departmentName}";
            }
            if ($method === 'DELETE') {
                return "User {$userName} deleted department: {$departmentName}";
            }
        }

        if (str_contains($routeName, 'login') || $routeName === 'unknown_route') {
            return "User {$userName} logged in";
        }

        if (str_contains($routeName, 'logout')) {
            return "User {$userName} logged out";
        }

        return "User {$userName} performed {$method} {$routeName}";
    }

    protected function getAuditableModel(Request $request, $response)
    {
        $routeName = $request->route()->getName();

        if (str_contains($routeName, 'tickets')) {
            $ticketId = $request->route('ticket');
            if ($ticketId) {
                $ticket = \Modules\Ticket\Models\Ticket::find($ticketId);
                // Ensure we return a single model, not a collection
                return $ticket instanceof \Modules\Ticket\Models\Ticket ? $ticket : null;
            }
        }

        if (str_contains($routeName, 'users')) {
            $userId = $request->route('user');
            if ($userId) {
                $user = \App\Models\User::find($userId);
                // Ensure we return a single model, not a collection
                return $user instanceof \App\Models\User ? $user : null;
            }
        }

        if (str_contains($routeName, 'departments')) {
            $departmentId = $request->route('departmentId');
            if ($departmentId) {
                $department = \Modules\Department\Models\Department::find($departmentId);
                // Ensure we return a single model, not a collection
                return $department instanceof \Modules\Department\Models\Department ? $department : null;
            }
        }

        return null;
    }

    protected function getDepartmentName($departmentId): string
    {
        if (!$departmentId) {
            return 'Unknown Department';
        }

        $department = \Modules\Department\Models\Department::find($departmentId);
        return $department ? $department->name : 'Unknown Department';
    }
}
