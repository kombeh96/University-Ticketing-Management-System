<?php

namespace Modules\Ticket\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Modules\Ticket\Services\TicketService;
use Modules\Ticket\Repositories\TicketCategoryRepository;
use Modules\Ticket\Services\AIRoutingService;
use Modules\Ticket\Requests\TicketStoreRequest;
use Modules\Ticket\Requests\TicketUpdateRequest;
use Modules\Ticket\Requests\TicketReplyRequest;
use Modules\Audit\Services\AuditService;
use Modules\Communication\Services\CommunicationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\Ticket\Models\Ticket;

class TicketController extends Controller
{
    protected $ticketService;
    protected $categoryRepository;
    protected $auditService;
    protected $communicationService;
    protected $aiRoutingService;

    public function __construct(
        TicketService $ticketService,
        TicketCategoryRepository $categoryRepository,
        AuditService $auditService,
        CommunicationService $communicationService,
        AIRoutingService $aiRoutingService
    ) {
        $this->ticketService = $ticketService;
        $this->categoryRepository = $categoryRepository;
        $this->auditService = $auditService;
        $this->communicationService = $communicationService;
        $this->aiRoutingService = $aiRoutingService;
        $this->middleware('auth');
    }

    /**
     * Find director's department using flexible matching
     */
    private function findDirectorDepartment($directorDepartmentField)
    {
        // Try exact match first
        $department = \Modules\Department\Models\Department::where('name', $directorDepartmentField)->first();
        if ($department) {
            return $department;
        }

        // Try partial match with key words
        $keywords = explode(' ', $directorDepartmentField);
        foreach ($keywords as $keyword) {
            if (strlen($keyword) > 2) { // Only use meaningful keywords
                $department = \Modules\Department\Models\Department::where('name', 'LIKE', '%' . $keyword . '%')->first();
                if ($department) {
                    return $department;
                }
            }
        }

        // Special mappings for common variations
        $mappings = [
            'IT Department' => 'IT Department',
            'IT' => 'IT Department',
            'Human Resources' => 'Human Resources',
            'HR' => 'Human Resources',
            'Computer Science' => 'Computer Science',
            'CS' => 'Computer Science',
            'Business Administration' => 'Business Administration',
            'BA' => 'Business Administration',
            'Administration' => 'Administration',
            'Student Affairs' => 'Student Affairs',
            'Procurement' => 'Procurement',
            'Registry' => 'Records',
            'Audit' => 'Audit',
        ];

        if (isset($mappings[$directorDepartmentField])) {
            return \Modules\Department\Models\Department::where('name', $mappings[$directorDepartmentField])->first();
        }

        return null;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'department_id', 'search', 'date_from', 'date_to']);
        
        // Filter based on user role
        if (auth()->user()->user_type === 'director') {
            // Directors can ONLY see tickets in their department, regardless of other permissions
            $filters['department_director'] = auth()->id();
        } elseif (auth()->user()->user_type === 'staff' || auth()->user()->user_type === 'faculty') {
            // Staff and faculty can see tickets assigned to them OR created by them
            $filters['assigned_or_created'] = auth()->id();
        } elseif (!auth()->user()->hasPermission('tickets.all') && auth()->user()->user_type !== 'super_admin') {
            if (auth()->user()->hasPermission('tickets.assign')) {
                // Show tickets assigned to user OR created by user (for managers who can assign tickets)
                $filters['assigned_or_created'] = auth()->id();
            } else {
                // Show tickets created by user OR assigned to user (for regular users)
                $filters['assigned_or_created'] = auth()->id();
            }
        }

        $perPage = $request->get('per_page', 10);
        $tickets = $this->ticketService->getTickets($filters, $perPage);
        // Eager load relationships to avoid N+1 queries
        $tickets->load(['user', 'department', 'category', 'assignedTo']);
        $categories = $this->categoryRepository->getActive();

        // Check if this is an AJAX request (for API usage)
        if ($request->expectsJson()) {
            return response()->json([
                'tickets' => $tickets,
                'categories' => $categories
            ]);
        }

        // Return view for web requests
        return view('tickets.index', compact('tickets', 'categories'));
    }

    public function create()
    {
        $categories = $this->categoryRepository->getActive();
        $departments = \Modules\Department\Models\Department::with('categories')->where('is_active', true)->get();
        return view('ticket::create', compact('categories', 'departments'));
    }

    public function store(TicketStoreRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = auth()->id();

        $attachments = $request->file('attachments') ?? [];

        $ticket = $this->ticketService->createTicket($data, $attachments);

        // AI Routing - Automatically assign ticket
        $routing = $this->aiRoutingService->routeTicket($ticket);
        
        if ($routing['staff'] && $routing['department']) {
            $ticket->update([
                'assigned_to' => $routing['staff']->id,
                'department_id' => $routing['department']->id,
                'auto_assigned_at' => now(),
                'routing_method' => $routing['routing_method'],
                'routing_confidence' => $routing['confidence'],
                'routing_data' => $routing,
                'processing_time' => $routing['processing_time'],
                'priority_boost' => $routing['priority_boost'] ?? false,
                'status' => 'assigned'
            ]);

            // Send assignment notification
            $this->communicationService->sendTicketAssignedNotification($ticket, $routing['staff']);
        }

        // Log ticket creation
        $this->auditService->log(
            'ticket_created',
            "New Ticket Created: {$ticket->ticket_number} - {$ticket->title}" . 
            ($routing['staff'] ? " - Auto-assigned to {$routing['staff']->name}" : ""),
            $ticket
        );

        // Send notifications to department staff
        $this->communicationService->sendTicketCreatedNotification($ticket);

        return redirect()->route('tickets.index')->with('success', 
            'Ticket created successfully!' . 
            ($routing['staff'] ? ' It has been automatically assigned to ' . $routing['staff']->name . '.' : '')
        );
    }

    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Check permissions - user can view their own tickets or if they have tickets.view permission
        // Directors can only view tickets in their department, regardless of other permissions
        if (auth()->user()->user_type === 'director') {
            // Find the director's department using flexible matching
            $directorDept = $this->findDirectorDepartment(auth()->user()->department);
            if (!$directorDept || $ticket->department_id !== $directorDept->id) {
                abort(403, 'You can only view tickets in your department');
            }
        } elseif (!auth()->user()->hasPermission('tickets.view') && 
            $ticket->user_id !== auth()->id() && 
            $ticket->assigned_to !== auth()->id()) {
            abort(403);
        }

        $ticket->load(['user', 'department', 'category', 'assignedTo', 'replies.user', 'attachments']);

        // Get department staff for assignment controls
        $departmentStaff = [];
        if ($ticket->department) {
            // Directors can only assign to staff in their own department
            if (auth()->user()->user_type === 'director') {
                // Ensure director can only assign within their department
                $directorDept = $this->findDirectorDepartment(auth()->user()->department);
                if ($directorDept && $ticket->department_id === $directorDept->id) {
                    $departmentStaff = User::where('department_id', $ticket->department_id)
                        ->where('id', '!=', auth()->id())
                        ->where('user_type', 'staff') // Only staff, not directors
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->get();
                }
            }
            // Super admins and others with manage permission can assign within ticket's department
            elseif (auth()->user()->hasPermission('tickets.manage')) {
                $departmentStaff = User::where('department_id', $ticket->department_id)
                    ->where('id', '!=', auth()->id())
                    ->where('user_type', 'staff') // Only staff, not directors
                    ->where('is_active', true)
                    ->orderBy('name')
                    ->get();
            }
        }

        // Get all staff for super admin global assignment (filter by ticket's department)
        $allStaff = [];
        if (auth()->user()->canAssignTicketsGlobally() && $ticket->department) {
            $allStaff = User::where('user_type', 'staff')
                ->where('department_id', $ticket->department_id)
                ->where('id', '!=', auth()->id())
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('ticket::show', compact('ticket', 'departmentStaff', 'allStaff'));
    }

    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Check if ticket is assigned - creator cannot edit assigned tickets
        if ($ticket->assigned_to && $ticket->user_id === auth()->id()) {
            abort(403, 'You cannot edit a ticket that has been assigned to someone');
        }
        
        // Check permissions - only ticket creator or users with manage permissions can edit
        if (auth()->user()->user_type === 'director') {
            // Directors can only edit tickets in their department AND they must be the creator
            $directorDept = $this->findDirectorDepartment(auth()->user()->department);
            if (!$directorDept || $ticket->department_id !== $directorDept->id || $ticket->user_id !== auth()->id()) {
                abort(403, 'You can only edit your own tickets in your department');
            }
        } elseif (!auth()->user()->hasPermission('tickets.manage') && $ticket->user_id !== auth()->id()) {
            abort(403, 'You can only edit your own tickets');
        }

        $categories = $this->categoryRepository->getActive();
        $ticket->load(['user', 'department', 'category', 'assignedTo']);

        return view('ticket::edit', compact('ticket', 'categories'));
    }

    public function update(TicketUpdateRequest $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Check if ticket is assigned - creator cannot update assigned tickets
        if ($ticket->assigned_to && $ticket->user_id === auth()->id()) {
            return redirect()
                ->back()
                ->with('error', 'You cannot update a ticket that has been assigned to someone')
                ->withInput();
        }
        
        // Check permissions - only ticket creator or users with manage permissions can update
        if (auth()->user()->user_type === 'director') {
            // Directors can only update tickets in their department AND they must be the creator
            $directorDept = $this->findDirectorDepartment(auth()->user()->department);
            if (!$directorDept || $ticket->department_id !== $directorDept->id || $ticket->user_id !== auth()->id()) {
                return redirect()
                    ->back()
                    ->with('error', 'You can only update your own tickets in your department')
                    ->withInput();
            }
        } elseif (!auth()->user()->hasPermission('tickets.manage') && $ticket->user_id !== auth()->id()) {
            return redirect()
                ->back()
                ->with('error', 'You can only update your own tickets')
                ->withInput();
        }

        $updatedTicket = $this->ticketService->updateTicket($ticket->id, $request->validated());

        // Log ticket update
        $this->auditService->log(
            'ticket_updated',
            "Ticket Updated: {$updatedTicket->ticket_number} - {$updatedTicket->title}",
            $updatedTicket
        );

        return redirect()
            ->route('tickets.show', $updatedTicket->id)
            ->with('success', 'Ticket updated successfully');
    }

    public function destroy($id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);
        
        // Check permissions
        if (!auth()->user()->hasPermission('manage-tickets')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete tickets'
            ], 403);
        }

        $this->ticketService->ticketRepository->delete($ticket->id);

        return response()->json([
            'success' => true,
            'message' => 'Ticket deleted successfully'
        ]);
    }

    public function assign(Request $request, Ticket $ticket): JsonResponse
    {
        $request->validate([
            'assigned_to' => 'required'
        ]);

        // Check permissions - only directors or users with manage permissions can assign
        if (auth()->user()->user_type === 'director') {
            // Directors can only assign tickets in their department
            $directorDept = $this->findDirectorDepartment(auth()->user()->department);
            if (!$directorDept || $ticket->department_id !== $directorDept->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only assign tickets in your department'
                ], 403);
            }
            // Directors are allowed to assign tickets within their department
        } elseif (auth()->user()->user_type === 'staff' || auth()->user()->user_type === 'faculty') {
            // Staff and faculty can assign tickets if they have manage permission
            if (!auth()->user()->hasPermission('tickets.manage')) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to assign tickets'
                ], 403);
            }
        } elseif (!auth()->user()->hasPermission('tickets.manage')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to assign tickets'
            ], 403);
        }

        // Handle self-assignment
        if ($request->assigned_to == 'self') {
            $assignedTo = auth()->id();
        } else {
            // Validate user ID exists
            $user = User::find($request->assigned_to);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected user not found'
                ], 422);
            }
            $assignedTo = $request->assigned_to;
        }

        $success = $this->ticketService->assignTicket($ticket->id, $assignedTo);

        // Send assignment notification
        if ($success) {
            $this->ticketService->sendAssignmentNotification($ticket, $assignedTo);
            
            // Log ticket assignment
            $assignedUser = User::find($assignedTo);
            $this->auditService->log(
                'ticket_assigned',
                "Ticket Assigned: {$ticket->ticket_number} assigned to {$assignedUser->name}",
                $ticket
            );

            // Send notification to assigned user
            $this->communicationService->sendTicketAssignedNotification($ticket, $assignedUser);
        }

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Ticket assigned successfully' : 'Failed to assign ticket'
        ]);
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        // Directors can only update status of tickets in their department, regardless of other permissions
        if (auth()->user()->user_type === 'director') {
            $directorDept = $this->findDirectorDepartment(auth()->user()->department);
            if (!$directorDept || $ticket->department_id !== $directorDept->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You can only update status of tickets in your department'
                ], 403);
            }
        }

        $request->validate([
            'status' => 'required|in:open,assigned,in_progress,pending,resolved,closed',
            'resolution_notes' => 'required_if:status,resolved'
        ]);

        $oldStatus = $ticket->status;
        $data = [];
        if ($request->status === 'resolved') {
            $data['resolution_notes'] = $request->resolution_notes;
        }

        $success = $this->ticketService->updateStatus($ticket->id, $request->status, $data);

        // Send notification if status changed
        if ($success && $oldStatus !== $request->status) {
            $this->ticketService->sendStatusChangeNotification($ticket, $oldStatus, $request->status);
            
            // Send status change notifications
            $this->communicationService->sendTicketStatusChangedNotification($ticket, $oldStatus, $request->status);
            
            // If ticket is resolved, send resolved notification
            if ($request->status === 'resolved') {
                $this->communicationService->sendTicketResolvedNotification($ticket);
            }
        }

        // Check if this is an AJAX request
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'Ticket status updated successfully' : 'Failed to update status'
            ]);
        }

        // For form submissions, redirect back to the ticket
        if ($success) {
            return redirect()->route('tickets.show', $ticket->id)
                ->with('success', 'Ticket status updated successfully');
        }

        return redirect()->route('tickets.show', $ticket->id)
            ->with('error', 'Failed to update status');
    }

    public function getLatestReplies(Ticket $ticket): JsonResponse
    {
        // Check permissions
        if (!auth()->user()->hasPermission('view-all-tickets') && 
            $ticket->user_id !== auth()->id() && 
            $ticket->assigned_to !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Get the latest reply timestamp from the request
        $lastReplyTime = request()->get('last_reply_time');
        
        $query = $ticket->replies()->orderBy('created_at', 'desc');
        
        if ($lastReplyTime) {
            $query->where('created_at', '>', $lastReplyTime);
        }
        
        $newReplies = $query->limit(5)->get();
        
        return response()->json([
            'new_replies' => $newReplies->map(function($reply) {
                return [
                    'id' => $reply->id,
                    'message' => $reply->message,
                    'user_name' => $reply->user->name,
                    'user_id' => $reply->user_id,
                    'is_internal_note' => $reply->is_internal_note,
                    'created_at' => $reply->created_at->toISOString(),
                    'is_from_customer' => $reply->user_id === $ticket->user_id
                ];
            })
        ]);
    }

    public function addReply(TicketReplyRequest $request, Ticket $ticket): JsonResponse
    {
        // Check permissions
        if (!auth()->user()->hasPermission('view-all-tickets') && 
            $ticket->user_id !== auth()->id() && 
            $ticket->assigned_to !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reply to this ticket'
            ], 403);
        }

        // Check if user can add internal notes
        $isInternalNote = $request->reply_type === 'internal';
        if ($isInternalNote && !auth()->user()->hasPermission('tickets.manage')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to add internal notes'
            ], 403);
        }

        $reply = $this->ticketService->addReply(
            $ticket->id,
            auth()->id(),
            $request->message,
            $isInternalNote
        );

        // Handle attachments
        $attachments = $request->file('attachments') ?? [];
        if (!empty($attachments)) {
            foreach ($attachments as $file) {
                $this->ticketService->addAttachment($ticket, $file, auth()->id());
            }
        }

        // Send notifications
        $this->ticketService->sendReplyNotifications($ticket, $reply, $isInternalNote);

        // Log ticket reply
        $this->auditService->log(
            $isInternalNote ? 'ticket_internal_note' : 'ticket_reply',
            ($isInternalNote ? 'Internal Note Added' : 'Reply Added') . " to ticket {$ticket->ticket_number}",
            $ticket
        );

        // Send reply notification (only for public replies, not internal notes)
        if (!$isInternalNote) {
            $this->communicationService->sendTicketReplyNotification($ticket, $reply);
        }

        return response()->json([
            'success' => true,
            'message' => $isInternalNote ? 'Internal note added successfully' : 'Reply added successfully',
            'reply' => $reply->load('user')
        ]);
    }

    public function uploadAttachment(Request $request, Ticket $ticket): JsonResponse
    {
        $request->validate([
            'attachment' => 'required|file|max:10240' // 10MB max
        ]);

        $attachment = $this->ticketService->addAttachment($ticket, $request->file('attachment'));

        return response()->json([
            'success' => true,
            'message' => 'Attachment uploaded successfully',
            'attachment' => $attachment
        ]);
    }

    public function deleteAttachment(Request $request, Ticket $ticket, int $attachmentId): JsonResponse
    {
        $attachment = $this->ticketService->ticketRepository->findAttachment($attachmentId);
        
        if (!$attachment || $attachment->ticket_id !== $ticket->id) {
            return response()->json([
                'success' => false,
                'message' => 'Attachment not found'
            ], 404);
        }

        // Check permissions
        if ($attachment->user_id !== auth()->id() && !auth()->user()->hasPermission('manage-tickets')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete this attachment'
            ], 403);
        }

        $success = $this->ticketService->deleteAttachment($attachmentId);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Attachment deleted successfully' : 'Failed to delete attachment'
        ]);
    }

    public function downloadAttachment(int $attachmentId)
    {
        $attachment = $this->ticketService->ticketRepository->findAttachment($attachmentId);
        
        if (!$attachment) {
            abort(404);
        }

        // Check permissions
        $ticket = $attachment->ticket;
        if (!auth()->user()->hasPermission('view-all-tickets') && 
            $ticket->user_id !== auth()->id() && 
            $ticket->assigned_to !== auth()->id()) {
            abort(403);
        }

        $filePath = storage_path('app/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath, $attachment->original_filename, [
            'Content-Type' => $attachment->mime_type,
        ]);
    }

    public function previewAttachment(int $attachmentId)
    {
        $attachment = $this->ticketService->ticketRepository->findAttachment($attachmentId);
        
        if (!$attachment || !$attachment->isImage()) {
            abort(404);
        }

        // Check permissions
        $ticket = $attachment->ticket;
        if (!auth()->user()->hasPermission('view-all-tickets') && 
            $ticket->user_id !== auth()->id() && 
            $ticket->assigned_to !== auth()->id()) {
            abort(403);
        }

        $filePath = storage_path('app/' . $attachment->file_path);
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->file($filePath, [
            'Content-Type' => $attachment->mime_type,
            'Content-Disposition' => 'inline; filename="' . $attachment->original_filename . '"',
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2'
        ]);

        $ticket = $this->ticketService->getTicketByNumber($request->term);

        if ($ticket) {
            // Check permissions
            if (!auth()->user()->hasPermission('view-all-tickets') && 
                $ticket->user_id !== auth()->id() && 
                $ticket->assigned_to !== auth()->id()) {
                $ticket = null;
            }
        }

        return response()->json([
            'success' => true,
            'ticket' => $ticket
        ]);
    }

    public function myTickets(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'search', 'date_from', 'date_to']);
        $tickets = $this->ticketService->getUserTickets(auth()->id(), $filters);
        
        return view('tickets.my-tickets', compact('tickets', 'filters'));
    }

    public function assignedTickets(Request $request)
    {
        $filters = $request->only(['status', 'priority', 'search', 'date_from', 'date_to']);
        $tickets = $this->ticketService->getAssignedTickets(auth()->id(), $filters);
        
        return view('ticket::assigned-tickets', compact('tickets', 'filters'));
    }

    /**
     * Get department staff for assignment
     */
    public function getDepartmentStaff($department): JsonResponse
    {
        try {
            // Check if user can manage this department
            if (!auth()->user()->canManageDepartmentTickets($department)) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $staff = $this->ticketService->getDepartmentStaffForAssignment($department);
            
            return response()->json([
                'success' => true,
                'staff' => $staff
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load department staff: ' . $e->getMessage()
            ], 500);
        }
    }
}
