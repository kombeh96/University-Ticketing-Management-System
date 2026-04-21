<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class UnifiedDepartmentController extends Controller
{
    /**
     * Display a listing of departments with analytics dashboard.
     */
    public function index(Request $request)
    {
        // Get real departments from database
        $departments = \Modules\Department\Models\Department::with(['manager', 'users'])
            ->withCount(['tickets', 'activeTickets', 'resolvedTickets'])
            ->get();
        
        // Calculate analytics for each department
        foreach ($departments as $department) {
            $department->analytics = $this->getDepartmentAnalytics($department->code);
        }
        
        return view('admin.departments.unified-index', [
            'departments' => $departments
        ]);
    }

    /**
     * Get default departments data.
     */
    private function getDefaultDepartments()
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'IT Department',
                'code' => 'it',
                'description' => 'Technical support, hardware, software, and network issues',
                'manager_id' => 1,
                'manager_name' => 'IT Manager',
                'email' => 'it@ustms.com',
                'phone' => '+220 123 4567',
                'location' => 'Building A, Room 101',
                'is_active' => true,
                'color' => 'blue'
            ],
            2 => [
                'id' => 2,
                'name' => 'Human Resources',
                'code' => 'hr',
                'description' => 'Employee relations, recruitment, benefits, and policies',
                'manager_id' => 2,
                'manager_name' => 'HR Manager',
                'email' => 'hr@ustms.com',
                'phone' => '+220 234 5678',
                'location' => 'Building A, Room 201',
                'is_active' => true,
                'color' => 'green'
            ],
            3 => [
                'id' => 3,
                'name' => 'Finance',
                'code' => 'finance',
                'description' => 'Accounting, budgeting, financial planning, and reporting',
                'manager_id' => 3,
                'manager_name' => 'Finance Manager',
                'email' => 'finance@ustms.com',
                'phone' => '+220 345 6789',
                'location' => 'Building B, Room 301',
                'is_active' => true,
                'color' => 'purple'
            ],
            4 => [
                'id' => 4,
                'name' => 'Academic Affairs',
                'code' => 'academic',
                'description' => 'Curriculum development, student services, and academic policies',
                'manager_id' => 4,
                'manager_name' => 'Academic Director',
                'email' => 'academic@ustms.com',
                'phone' => '+220 456 7890',
                'location' => 'Building C, Room 401',
                'is_active' => true,
                'color' => 'orange'
            ],
            5 => [
                'id' => 5,
                'name' => 'Student Services',
                'code' => 'student',
                'description' => 'Student registration, records, and support services',
                'manager_id' => 5,
                'manager_name' => 'Student Services Director',
                'email' => 'student@ustms.com',
                'phone' => '+220 567 8901',
                'location' => 'Building D, Room 501',
                'is_active' => false,
                'color' => 'red'
            ]
        ];
    }

    /**
     * Display detailed department dashboard.
     */
    public function show($departmentId)
    {
        // Get real department data from database
        $department = \Modules\Department\Models\Department::find($departmentId);
        
        if (!$department) {
            abort(404, 'Department not found');
        }

        // Get comprehensive analytics
        $analytics = $this->getDepartmentAnalytics($department->code);
        $tickets = $this->getDepartmentTickets($department->code);

        // Get users for manager selection
        $users = User::all();

        return view('admin.departments.unified-show', [
            'department' => $department,
            'analytics' => $analytics,
            'tickets' => $tickets,
            'users' => $users
        ]);
    }

    /**
     * Show the form for creating a new department.
     */
    public function create()
    {
        $users = User::all();
        return view('admin.departments.unified-create', compact('users'));
    }

    /**
     * Store a newly created department.
     */
    public function store(Request $request): JsonResponse
    {
        // Custom validation for session-based storage
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|integer|exists:users,id',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'is_active' => 'sometimes|boolean',
        ]);

        // Check if department code already exists in session
        $departments = Session::get('departments', $this->getDefaultDepartments());
        foreach ($departments as $department) {
            if ($department['code'] === $validated['code']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Department code already exists'
                ], 422);
            }
        }

        // Get current departments from session or use defaults
        $departments = Session::get('departments', $this->getDefaultDepartments());
        
        // Generate new ID
        $newId = max(array_keys($departments)) + 1;
        
        // Create new department
        $newDepartment = [
            'id' => $newId,
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? '',
            'manager_id' => $validated['manager_id'] ?? null,
            'manager_name' => ($validated['manager_id'] ?? null) ? User::find($validated['manager_id'])->name : 'Unassigned',
            'email' => $validated['email'] ?? '',
            'phone' => $validated['phone'] ?? '',
            'location' => $validated['location'] ?? '',
            'is_active' => isset($validated['is_active']) ? (bool)$validated['is_active'] : true,
            'color' => $this->getDepartmentColor($validated['code'])
        ];
        
        // Add to departments array
        $departments[$newId] = $newDepartment;
        
        // Store updated departments back to session
        Session::put('departments', $departments);

        return response()->json([
            'success' => true,
            'message' => 'Department created successfully',
            'department' => $newDepartment
        ]);
    }

    /**
     * Show the form for editing the specified department.
     */
    public function edit($departmentId)
    {
        // Get departments from session or use defaults
        $departments = Session::get('departments', $this->getDefaultDepartments());
        
        $department = $departments[$departmentId] ?? null;
        
        if (!$department) {
            abort(404, 'Department not found');
        }

        $users = User::all();
        return view('admin.departments.unified-edit', compact('department', 'users'));
    }

    /**
     * Update the specified department.
     */
    public function update(Request $request, $departmentId): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'code' => 'required|string|max:10',
                'description' => 'nullable|string',
                'manager_id' => 'nullable|integer|exists:users,id',
                'email' => 'nullable|email',
                'phone' => 'nullable|string|max:20',
                'location' => 'nullable|string|max:255',
                'is_active' => 'sometimes|boolean',
            ]);

            // Find the department in database
            $department = \Modules\Department\Models\Department::find($departmentId);
            
            if (!$department) {
                return response()->json([
                    'success' => false,
                    'message' => 'Department not found'
                ], 404);
            }

            // Check if department code already exists (excluding current department)
            $existingDepartment = \Modules\Department\Models\Department::where('code', $validated['code'])
                ->where('id', '!=', $departmentId)
                ->first();
            
            if ($existingDepartment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Department code already exists'
                ], 422);
            }
            
            // Update the department
            $department->update($validated);
            
            // Load the manager relationship for response
            $department->load('manager');
            
            return response()->json([
                'success' => true,
                'message' => 'Department updated successfully',
                'department' => $department
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified department.
     */
    public function destroy($departmentId): JsonResponse
    {
        // Get current departments from session or use defaults
        $departments = Session::get('departments', $this->getDefaultDepartments());
        
        // Remove the department if it exists
        if (isset($departments[$departmentId])) {
            unset($departments[$departmentId]);
            
            // Store updated departments back to session
            Session::put('departments', $departments);
            
            return response()->json([
                'success' => true,
                'message' => 'Department deleted successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Department not found'
        ], 404);
    }

    /**
     * Get department analytics data.
     */
    private function getDepartmentAnalytics($departmentCode)
    {
        // Get real department data from database
        $department = \Modules\Department\Models\Department::where('code', $departmentCode)->first();
        if (!$department) {
            return $this->getDefaultAnalytics();
        }

        $departmentTickets = \Modules\Ticket\Models\Ticket::where('department_id', $department->id)
            ->with(['user', 'assignedTo', 'department'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return [
            'total_tickets' => $departmentTickets->count(),
            'active_tickets' => $departmentTickets->whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])->count(),
            'resolved_today' => $departmentTickets->where('status', 'resolved')->filter(function($ticket) {
                return $ticket->updated_at->isToday();
            })->count(),
            'average_resolution_time' => $this->getAverageResolutionTimeFromDatabase($departmentTickets),
            'priority_breakdown' => $this->getPriorityBreakdownFromDatabase($departmentTickets),
            'status_breakdown' => $this->getStatusBreakdownFromDatabase($departmentTickets),
            'recent_activity' => $departmentTickets->take(5),
            'color' => $this->getDepartmentColor($departmentCode)
        ];
    }

    /**
     * Get tickets for a specific department.
     */
    private function getDepartmentTickets($departmentCode)
    {
        // Get real department data from database
        $department = \Modules\Department\Models\Department::where('code', $departmentCode)->first();
        
        if (!$department) {
            return collect([]);
        }

        // Get real tickets for this department
        return \Modules\Ticket\Models\Ticket::where('department_id', $department->id)
            ->with(['user', 'assignedTo', 'department'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    /**
     * Determine if a ticket should be linked to a department based on category.
     */
    private function shouldTicketLinkToDepartment($ticket, $departmentCode)
    {
        $categoryMappings = [
            'it' => ['hardware', 'software', 'network', 'server', 'computer', 'laptop', 'printer', 'email', 'internet'],
            'hr' => ['hr', 'human resources', 'recruitment', 'training', 'policy', 'benefits', 'leave', 'attendance'],
            'finance' => ['finance', 'accounting', 'budget', 'payment', 'invoice', 'salary', 'expense', 'financial'],
            'academic' => ['academic', 'curriculum', 'course', 'exam', 'grade', 'student', 'faculty', 'education'],
            'student' => ['student', 'registration', 'admission', 'records', 'transcript', 'graduation', 'campus']
        ];

        $ticketCategory = strtolower($ticket['category'] ?? '');
        $ticketTitle = strtolower($ticket['title'] ?? '');
        $ticketDescription = strtolower($ticket['description'] ?? '');

        // Check if department code matches category directly
        if (strpos($ticketCategory, $departmentCode) !== false) {
            return true;
        }

        // Check keyword mappings
        if (isset($categoryMappings[$departmentCode])) {
            foreach ($categoryMappings[$departmentCode] as $keyword) {
                if (strpos($ticketTitle, $keyword) !== false || 
                    strpos($ticketDescription, $keyword) !== false) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Get real tickets data from database.
     */
    private function getDefaultTickets()
    {
        return \Modules\Ticket\Models\Ticket::with(['user', 'assignedTo', 'department'])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get priority breakdown for tickets.
     */
    private function getPriorityBreakdown($tickets)
    {
        return [
            'critical' => $tickets->where('priority', 'critical')->count(),
            'high' => $tickets->where('priority', 'high')->count(),
            'medium' => $tickets->where('priority', 'medium')->count(),
            'low' => $tickets->where('priority', 'low')->count(),
        ];
    }

    /**
     * Get status breakdown for tickets.
     */
    private function getStatusBreakdown($tickets)
    {
        return [
            'open' => $tickets->where('status', 'open')->count(),
            'assigned' => $tickets->where('status', 'assigned')->count(),
            'in-progress' => $tickets->where('status', 'in-progress')->count(),
            'pending' => $tickets->where('status', 'pending')->count(),
            'resolved' => $tickets->where('status', 'resolved')->count(),
            'closed' => $tickets->where('status', 'closed')->count(),
        ];
    }

    /**
     * Get department color based on code.
     */
    private function getDepartmentColor($departmentCode)
    {
        $colors = [
            'it' => 'blue',
            'hr' => 'green',
            'finance' => 'purple',
            'academic' => 'orange',
            'student' => 'red',
            'operations' => 'indigo',
            'marketing' => 'pink',
            'research' => 'teal'
        ];

        return $colors[$departmentCode] ?? 'gray';
    }

    /**
     * Get average resolution time for department tickets (numeric).
     */
    private function getAverageResolutionTimeNumeric($tickets)
    {
        $resolvedTickets = collect($tickets)->filter(function($ticket) {
            return $ticket['status'] === 'resolved' && isset($ticket['resolved_at']);
        });

        if ($resolvedTickets->isEmpty()) {
            return 0;
        }

        $totalMinutes = $resolvedTickets->sum(function($ticket) {
            $created = Carbon::parse($ticket['created_at']);
            $resolved = Carbon::parse($ticket['resolved_at']);
            return $created->diffInMinutes($resolved);
        });

        return $totalMinutes / $resolvedTickets->count();
    }

    private function getDefaultAnalytics()
    {
        return [
            'total_tickets' => 0,
            'active_tickets' => 0,
            'resolved_today' => 0,
            'average_resolution_time' => 0,
            'priority_breakdown' => ['critical' => 0, 'high' => 0, 'medium' => 0, 'low' => 0],
            'status_breakdown' => ['open' => 0, 'assigned' => 0, 'in-progress' => 0, 'pending' => 0, 'resolved' => 0, 'closed' => 0],
            'recent_activity' => [],
            'color' => 'gray'
        ];
    }

    private function getAverageResolutionTimeFromDatabase($tickets)
    {
        $resolvedTickets = $tickets->where('status', 'resolved')->whereNotNull('updated_at');
        
        if ($resolvedTickets->isEmpty()) {
            return 0;
        }

        $totalMinutes = $resolvedTickets->sum(function($ticket) {
            $created = $ticket->created_at;
            $resolved = $ticket->updated_at; // Use updated_at as proxy for resolution time
            return $created->diffInMinutes($resolved);
        });

        return round($totalMinutes / $resolvedTickets->count());
    }

    private function getPriorityBreakdownFromDatabase($tickets)
    {
        return [
            'critical' => $tickets->where('priority', 'critical')->count(),
            'high' => $tickets->where('priority', 'high')->count(),
            'medium' => $tickets->where('priority', 'medium')->count(),
            'low' => $tickets->where('priority', 'low')->count(),
        ];
    }

    private function getStatusBreakdownFromDatabase($tickets)
    {
        return [
            'open' => $tickets->where('status', 'open')->count(),
            'assigned' => $tickets->where('status', 'assigned')->count(),
            'in-progress' => $tickets->where('status', 'in-progress')->count(),
            'pending' => $tickets->where('status', 'pending')->count(),
            'resolved' => $tickets->where('status', 'resolved')->count(),
            'closed' => $tickets->where('status', 'closed')->count(),
        ];
    }
}
