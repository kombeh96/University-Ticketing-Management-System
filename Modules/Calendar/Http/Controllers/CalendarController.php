<?php

namespace Modules\Calendar\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Modules\Calendar\Models\Calendar;
use Modules\Calendar\Models\CalendarEvent;
use Modules\Ticket\Models\Ticket;
use Modules\Auth\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Get calendars user can access
        $calendars = Calendar::where(function($query) use ($user) {
            $query->where('is_public', true)
                  ->orWhere('created_by', $user->id)
                  ->orWhere('department_id', $user->department_id);
        })->with(['creator', 'department', 'events' => function($query) {
            $query->whereDate('start_date', '>=', now()->subMonth())
                  ->whereDate('start_date', '<=', now()->addMonth());
        }])->get();

        // Get upcoming events
        $upcomingEvents = CalendarEvent::whereHas('calendar', function($query) use ($user) {
            $query->where('is_public', true)
                  ->orWhere('created_by', $user->id)
                  ->orWhere('department_id', $user->department_id);
        })->upcoming()->with(['calendar', 'assignee', 'ticket'])
          ->orderBy('start_date')
          ->take(10)
          ->get();

        // Get today's events
        $todayEvents = CalendarEvent::whereHas('calendar', function($query) use ($user) {
            $query->where('is_public', true)
                  ->orWhere('created_by', $user->id)
                  ->orWhere('department_id', $user->department_id);
        })->today()->with(['calendar', 'assignee', 'ticket'])
          ->orderBy('start_date')
          ->get();

        // Get ticket deadlines
        $ticketDeadlines = $this->getTicketDeadlines($user);

        return view('calendar.index', compact('calendars', 'upcomingEvents', 'todayEvents', 'ticketDeadlines'));
    }

    public function getEvents(Request $request)
    {
        $start = $request->input('start');
        $end = $request->input('end');
        $user = Auth::user();

        $events = CalendarEvent::whereHas('calendar', function($query) use ($user) {
            $query->where('is_public', true)
                  ->orWhere('created_by', $user->id)
                  ->orWhere('department_id', $user->department_id);
        })->whereBetween('start_date', [$start, $end])
          ->with(['calendar', 'assignee', 'ticket'])
          ->get();

        // Add ticket deadlines as events
        $ticketDeadlines = $this->getTicketDeadlines($user, $start, $end);
        
        $calendarEvents = $events->map(function($event) {
            return [
                'id' => $event->id,
                'title' => $event->title,
                'start' => $event->start_date->toISOString(),
                'end' => $event->end_date->toISOString(),
                'allDay' => $event->all_day,
                'backgroundColor' => $this->getEventColor($event),
                'borderColor' => $this->getEventColor($event),
                'extendedProps' => [
                    'type' => $event->event_type,
                    'priority' => $event->priority,
                    'status' => $event->status,
                    'location' => $event->location,
                    'description' => $event->description,
                    'assignee' => $event->assignee ? $event->assignee->name : null,
                    'calendar' => $event->calendar->name,
                    'ticket_id' => $event->ticket_id,
                    'is_ticket_deadline' => false
                ]
            ];
        });

        return response()->json($calendarEvents->merge($ticketDeadlines));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'all_day' => 'boolean',
            'location' => 'nullable|string|max:255',
            'event_type' => 'required|in:meeting,deadline,reminder,maintenance,training,other',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'calendar_id' => 'required|exists:calendars,id',
            'assigned_to' => 'nullable|exists:users,id',
            'ticket_id' => 'nullable|exists:tickets,id',
            'reminder_minutes' => 'nullable|array',
            'recurrence_rule' => 'nullable|string',
            'is_recurring' => 'boolean'
        ]);

        // Check calendar access
        $calendar = Calendar::findOrFail($validated['calendar_id']);
        $this->checkCalendarAccess($calendar);

        $event = CalendarEvent::create(array_merge($validated, [
            'created_by' => Auth::id()
        ]));

        // Sync with external calendar if enabled
        if ($calendar->sync_enabled) {
            $this->syncEventToExternal($event);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully',
            'event' => $event->load(['calendar', 'assignee', 'ticket'])
        ]);
    }

    public function update(Request $request, $id)
    {
        $event = CalendarEvent::findOrFail($id);
        $this->checkEventAccess($event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'all_day' => 'boolean',
            'location' => 'nullable|string|max:255',
            'event_type' => 'required|in:meeting,deadline,reminder,maintenance,training,other',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'assigned_to' => 'nullable|exists:users,id',
            'reminder_minutes' => 'nullable|array',
            'recurrence_rule' => 'nullable|string',
            'is_recurring' => 'boolean'
        ]);

        $event->update($validated);

        // Sync with external calendar if enabled
        if ($event->calendar->sync_enabled) {
            $this->syncEventToExternal($event);
        }

        return response()->json([
            'success' => true,
            'message' => 'Event updated successfully',
            'event' => $event->load(['calendar', 'assignee', 'ticket'])
        ]);
    }

    public function destroy($id)
    {
        $event = CalendarEvent::findOrFail($id);
        $this->checkEventAccess($event);

        // Remove from external calendar if synced
        if ($event->calendar->sync_enabled && $event->external_event_id) {
            $this->removeFromExternalCalendar($event);
        }

        $event->delete();

        return response()->json([
            'success' => true,
            'message' => 'Event deleted successfully'
        ]);
    }

    public function createCalendar(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:20',
            'is_public' => 'boolean',
            'department_id' => 'nullable|exists:departments,id',
            'calendar_type' => 'required|in:personal,department,project,system',
            'sync_url' => 'nullable|url',
            'sync_enabled' => 'boolean'
        ]);

        $calendar = Calendar::create(array_merge($validated, [
            'created_by' => Auth::id()
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Calendar created successfully',
            'calendar' => $calendar->load(['creator', 'department'])
        ]);
    }

    public function syncCalendar($calendarId)
    {
        $calendar = Calendar::findOrFail($calendarId);
        $this->checkCalendarAccess($calendar);

        if (!$calendar->sync_enabled || !$calendar->sync_url) {
            return response()->json([
                'success' => false,
                'message' => 'Calendar sync is not enabled'
            ]);
        }

        try {
            $synced = $this->performCalendarSync($calendar);
            
            return response()->json([
                'success' => true,
                'message' => "Calendar synced successfully. {$synced} events processed.",
                'last_sync_at' => now()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Calendar sync failed: ' . $e->getMessage()
            ]);
        }
    }

    private function getTicketDeadlines($user, $startDate = null, $endDate = null)
    {
        $query = Ticket::where(function($query) use ($user) {
            $query->where('assigned_to', $user->id)
                  ->orWhere('department_id', $user->department_id);
        })->whereNotNull('due_date')
          ->where('status', '!=', 'closed');

        if ($startDate && $endDate) {
            $query->whereBetween('due_date', [$startDate, $endDate]);
        }

        return $query->get()->map(function($ticket) {
            return [
                'id' => 'ticket_' . $ticket->id,
                'title' => 'Deadline: ' . $ticket->title,
                'start' => $ticket->due_date->toISOString(),
                'end' => $ticket->due_date->addHour()->toISOString(),
                'allDay' => true,
                'backgroundColor' => $this->getPriorityColor($ticket->priority),
                'borderColor' => $this->getPriorityColor($ticket->priority),
                'extendedProps' => [
                    'type' => 'deadline',
                    'priority' => $ticket->priority,
                    'status' => $ticket->status,
                    'location' => 'Ticket System',
                    'description' => $ticket->description,
                    'assignee' => $ticket->assignedTo ? $ticket->assignedTo->name : null,
                    'calendar' => 'Ticket Deadlines',
                    'ticket_id' => $ticket->id,
                    'is_ticket_deadline' => true
                ]
            ];
        });
    }

    private function getEventColor($event)
    {
        $colors = [
            'meeting' => '#3B82F6',
            'deadline' => '#EF4444',
            'reminder' => '#F59E0B',
            'maintenance' => '#8B5CF6',
            'training' => '#10B981',
            'other' => '#6B7280'
        ];

        return $colors[$event->event_type] ?? '#6B7280';
    }

    private function getPriorityColor($priority)
    {
        $colors = [
            'low' => '#10B981',
            'medium' => '#F59E0B',
            'high' => '#F97316',
            'critical' => '#EF4444'
        ];

        return $colors[$priority] ?? '#6B7280';
    }

    private function checkCalendarAccess($calendar)
    {
        $user = Auth::user();
        
        if (!$calendar->is_public && 
            $calendar->created_by !== $user->id && 
            $calendar->department_id !== $user->department_id) {
            abort(403, 'Access denied to this calendar');
        }
    }

    private function checkEventAccess($event)
    {
        $this->checkCalendarAccess($event->calendar);
    }

    private function syncEventToExternal($event)
    {
        // Implementation for external calendar sync (Google Calendar, Outlook, etc.)
        // This would integrate with external calendar APIs
        $event->update(['sync_status' => 'synced']);
    }

    private function removeFromExternalCalendar($event)
    {
        // Implementation for removing from external calendar
        $event->update(['sync_status' => 'deleted']);
    }

    private function performCalendarSync($calendar)
    {
        // Implementation for full calendar synchronization
        $calendar->update(['last_sync_at' => now()]);
        return 0; // Return number of synced events
    }
}
