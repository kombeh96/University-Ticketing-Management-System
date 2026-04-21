<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        // Get some basic statistics for reporting
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_tickets' => \Modules\Ticket\Models\Ticket::count(),
            'open_tickets' => \Modules\Ticket\Models\Ticket::whereIn('status', ['open', 'in-progress'])->count(),
            'resolved_tickets' => \Modules\Ticket\Models\Ticket::where('status', 'resolved')->count(),
            'closed_tickets' => \Modules\Ticket\Models\Ticket::where('status', 'closed')->count(),
        ];

        // Get enhanced department statistics from database
        $departments = \Modules\Department\Models\Department::withCount(['tickets', 'activeTickets', 'resolvedTickets'])->get();
        $departmentStats = [];
        
        foreach ($departments as $department) {
            $departmentStats[$department->code] = [
                'total_tickets' => $department->tickets_count,
                'active_tickets' => $department->active_tickets_count ?? 0,
                'resolved_tickets' => $department->resolved_tickets_count ?? 0,
                'resolution_rate' => $department->tickets_count > 0 ? round(($department->resolved_tickets_count ?? 0) / $department->tickets_count * 100, 1) : 0,
                'avg_resolution_time' => $this->getAverageResolutionTime($department->id),
                'manager_name' => $department->manager ? $department->manager->name : 'Unassigned'
            ];
        }

        // Get additional statistics
        $stats['total_departments'] = $departments->count();
        $stats['active_departments'] = $departments->where('is_active', true)->count();
        $stats['inactive_departments'] = $departments->where('is_active', false)->count();

        // Get user role distribution from database
        $userRoleStats = [
            'super_admin' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'super_admin');
            })->count(),
            'admin' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'admin');
            })->count(),
            'manager' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'manager');
            })->count(),
            'staff' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'staff');
            })->count(),
            'faculty' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'faculty');
            })->count(),
            'student' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'student');
            })->count(),
        ];

        return view('superadmin.reports.index', compact('stats', 'departmentStats', 'departments', 'userRoleStats'));
    }

    private function getAverageResolutionTime($departmentId)
    {
        $resolvedTickets = \Modules\Ticket\Models\Ticket::where('department_id', $departmentId)
            ->where('status', 'resolved')
            ->get();

        if ($resolvedTickets->isEmpty()) {
            return 'N/A';
        }

        $totalHours = $resolvedTickets->sum(function($ticket) {
            if ($ticket->resolved_at) {
                return $ticket->created_at->diffInHours($ticket->resolved_at);
            }
            return 0;
        });

        $avgHours = $totalHours / $resolvedTickets->count();
        
        if ($avgHours < 24) {
            return round($avgHours, 1) . ' hours';
        } else {
            return round($avgHours / 24, 1) . ' days';
        }
    }

    public function exportSummary()
    {
        $departments = \Modules\Department\Models\Department::withCount(['tickets', 'activeTickets', 'resolvedTickets'])
            ->with('manager')
            ->get();

        $summaryData = [];
        foreach ($departments as $department) {
            $resolutionRate = $department->tickets_count > 0 ? 
                round(($department->resolved_tickets_count ?? 0) / $department->tickets_count * 100, 1) : 0;
            
            $summaryData[] = [
                'Department Name' => $department->name,
                'Department Code' => $department->code,
                'Manager' => $department->manager ? $department->manager->name : 'Unassigned',
                'Total Tickets' => $department->tickets_count,
                'Active Tickets' => $department->active_tickets_count ?? 0,
                'Resolved Tickets' => $department->resolved_tickets_count ?? 0,
                'Resolution Rate (%)' => $resolutionRate,
                'Average Resolution Time' => $this->getAverageResolutionTime($department->id),
                'Status' => $department->is_active ? 'Active' : 'Inactive'
            ];
        }

        $filename = 'department_summary_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($summaryData) {
            $file = fopen('php://output', 'w');
            
            // Add CSV header
            fputcsv($file, array_keys($summaryData[0]));
            
            // Add data rows
            foreach ($summaryData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportDetailed()
    {
        $tickets = \Modules\Ticket\Models\Ticket::with(['user', 'assignedTo', 'department'])
            ->orderBy('created_at', 'desc')
            ->get();

        $detailedData = [];
        foreach ($tickets as $ticket) {
            $detailedData[] = [
                'Ticket ID' => $ticket->ticket_number,
                'Title' => $ticket->title,
                'Description' => strip_tags($ticket->description),
                'Department' => $ticket->department ? $ticket->department->name : 'N/A',
                'Created By' => $ticket->user ? $ticket->user->name : 'N/A',
                'Assigned To' => $ticket->assignedTo ? $ticket->assignedTo->name : 'Unassigned',
                'Priority' => $ticket->priority,
                'Status' => $ticket->status,
                'Created At' => $ticket->created_at->format('Y-m-d H:i:s'),
                'Updated At' => $ticket->updated_at->format('Y-m-d H:i:s'),
                'Resolved At' => $ticket->resolved_at ? $ticket->resolved_at->format('Y-m-d H:i:s') : 'N/A'
            ];
        }

        $filename = 'detailed_tickets_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($detailedData) {
            $file = fopen('php://output', 'w');
            
            // Add CSV header
            fputcsv($file, array_keys($detailedData[0]));
            
            // Add data rows
            foreach ($detailedData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportUserRoles()
    {
        $userRoles = [
            'super_admin' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'super_admin');
            })->count(),
            'admin' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'admin');
            })->count(),
            'manager' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'manager');
            })->count(),
            'staff' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'staff');
            })->count(),
            'faculty' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'faculty');
            })->count(),
            'student' => \App\Models\User::whereHas('roles', function($query) {
                $query->where('name', 'student');
            })->count(),
        ];

        $roleData = [];
        foreach ($userRoles as $role => $count) {
            $roleData[] = [
                'Role' => ucwords(str_replace('_', ' ', $role)),
                'User Count' => $count,
                'Percentage' => \App\Models\User::count() > 0 ? 
                    round($count / \App\Models\User::count() * 100, 1) : 0
            ];
        }

        $filename = 'user_roles_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($roleData) {
            $file = fopen('php://output', 'w');
            
            // Add CSV header
            fputcsv($file, ['Role', 'User Count', 'Percentage']);
            
            // Add data rows
            foreach ($roleData as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
