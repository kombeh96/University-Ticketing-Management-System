<?php

namespace Modules\Ticket\Services;

use Modules\Ticket\Models\Ticket;
use Modules\Department\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AIRoutingService
{
    /**
     * Level 1: Category-Based Routing (MVP)
     */
    public function routeByCategory(Ticket $ticket): ?array
    {
        try {
            $department = Department::where('id', $ticket->category_id)
                ->orWhereHas('categories', function($query) use ($ticket) {
                    $query->where('categories.id', $ticket->category_id);
                })
                ->first();

            if (!$department) {
                Log::warning('No department found for category', ['category_id' => $ticket->category_id]);
                return null;
            }

            $staff = $this->findLeastBusyStaff($department->id);
            
            return [
                'department' => $department,
                'staff' => $staff,
                'routing_method' => 'category_based',
                'confidence' => 0.85
            ];
        } catch (\Exception $e) {
            Log::error('Category-based routing failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Level 2: Keyword-Based Routing (Smart Feature)
     */
    public function routeByKeywords(Ticket $ticket): ?array
    {
        try {
            $keywords = $this->extractKeywords($ticket->description);
            $department = $this->matchKeywordsToDepartment($keywords);

            if (!$department) {
                // Fallback to category-based routing
                return $this->routeByCategory($ticket);
            }

            $staff = $this->findLeastBusyStaff($department->id);
            
            return [
                'department' => $department,
                'staff' => $staff,
                'routing_method' => 'keyword_based',
                'matched_keywords' => $keywords,
                'confidence' => $this->calculateConfidence($keywords, $department)
            ];
        } catch (\Exception $e) {
            Log::error('Keyword-based routing failed', ['error' => $e->getMessage()]);
            return $this->routeByCategory($ticket);
        }
    }

    /**
     * Level 3: Load Balancing (Advanced)
     */
    public function findLeastBusyStaff(int $departmentId): ?User
    {
        try {
            return User::where('department_id', $departmentId)
                ->where('user_type', 'staff')
                ->where('is_active', true)
                ->where('employment_status', 'active')
                ->withCount(['assignedTickets' => function($query) {
                    $query->whereIn('status', ['open', 'assigned', 'in_progress']);
                }])
                ->orderBy('assigned_tickets_count')
                ->orderBy('created_at') // Prefer more experienced staff
                ->first();
        } catch (\Exception $e) {
            Log::error('Load balancing failed', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Level 4: Priority-Based Routing
     */
    public function routeByPriority(Ticket $ticket): ?array
    {
        try {
            $baseRouting = $this->routeByKeywords($ticket);
            
            if (!$baseRouting) {
                return null;
            }

            // For critical priority, assign to senior staff immediately
            if ($ticket->priority === 'critical') {
                $seniorStaff = $this->findSeniorStaff($baseRouting['department']->id);
                if ($seniorStaff) {
                    $baseRouting['staff'] = $seniorStaff;
                    $baseRouting['priority_boost'] = true;
                    $baseRouting['routing_method'] = 'priority_based';
                }
            }

            return $baseRouting;
        } catch (\Exception $e) {
            Log::error('Priority-based routing failed', ['error' => $e->getMessage()]);
            return $this->routeByKeywords($ticket);
        }
    }

    /**
     * Main AI Routing Method - combines all levels
     */
    public function routeTicket(Ticket $ticket): array
    {
        $startTime = microtime(true);
        
        // Start with Level 4 (most advanced) and fallback as needed
        $routing = $this->routeByPriority($ticket);
        
        if (!$routing) {
            $routing = [
                'department' => null,
                'staff' => null,
                'routing_method' => 'failed',
                'confidence' => 0,
                'error' => 'All routing methods failed'
            ];
        }

        $routing['processing_time'] = round((microtime(true) - $startTime) * 1000, 2);
        
        // Log routing decision
        Log::info('Ticket routed', [
            'ticket_id' => $ticket->id,
            'method' => $routing['routing_method'],
            'department' => $routing['department']?->name,
            'staff' => $routing['staff']?->name,
            'confidence' => $routing['confidence'],
            'processing_time' => $routing['processing_time']
        ]);

        return $routing;
    }

    /**
     * Extract keywords from ticket description
     */
    private function extractKeywords(string $description): array
    {
        $keywordMap = $this->getKeywordMapping();
        $foundKeywords = [];
        
        foreach ($keywordMap as $keyword => $department) {
            if (Str::contains(strtolower($description), strtolower($keyword))) {
                $foundKeywords[] = $keyword;
            }
        }
        
        return $foundKeywords;
    }

    /**
     * Match keywords to department
     */
    private function matchKeywordsToDepartment(array $keywords): ?Department
    {
        if (empty($keywords)) {
            return null;
        }

        $keywordMap = $this->getKeywordMapping();
        $departmentScores = [];

        foreach ($keywords as $keyword) {
            if (isset($keywordMap[$keyword])) {
                $deptName = $keywordMap[$keyword];
                $departmentScores[$deptName] = ($departmentScores[$deptName] ?? 0) + 1;
            }
        }

        if (empty($departmentScores)) {
            return null;
        }

        // Get department with highest score
        $bestDeptName = array_keys($departmentScores, max($departmentScores))[0];
        
        return Department::where('name', $bestDeptName)->first();
    }

    /**
     * Calculate routing confidence
     */
    private function calculateConfidence(array $keywords, Department $department): float
    {
        $baseConfidence = 0.7;
        $keywordBoost = min(count($keywords) * 0.1, 0.3);
        
        return min($baseConfidence + $keywordBoost, 0.95);
    }

    /**
     * Find senior staff for critical tickets
     */
    private function findSeniorStaff(int $departmentId): ?User
    {
        return User::where('department_id', $departmentId)
            ->where('user_type', 'staff')
            ->where('is_active', true)
            ->where('employment_status', 'active')
            ->where('position', 'like', '%senior%')
            ->orWhere('position', 'like', '%lead%')
            ->orWhere('position', 'like', '%head%')
            ->withCount(['assignedTickets' => function($query) {
                $query->whereIn('status', ['open', 'assigned', 'in_progress']);
            }])
            ->orderBy('assigned_tickets_count')
            ->first();
    }

    /**
     * Keyword to Department Mapping
     */
    private function getKeywordMapping(): array
    {
        return [
            // Network/IT Keywords
            'internet' => 'IT Department',
            'wifi' => 'IT Department',
            'network' => 'IT Department',
            'connection' => 'IT Department',
            'password' => 'IT Department',
            'login' => 'IT Department',
            'computer' => 'IT Department',
            'laptop' => 'IT Department',
            'software' => 'IT Department',
            'hardware' => 'IT Department',
            'email' => 'IT Department',
            'printer' => 'IT Department',
            'server' => 'IT Department',
            'vpn' => 'IT Department',
            'access' => 'IT Department',
            
            // Finance Keywords
            'fees' => 'Finance Department',
            'payment' => 'Finance Department',
            'invoice' => 'Finance Department',
            'refund' => 'Finance Department',
            'scholarship' => 'Finance Department',
            'bursary' => 'Finance Department',
            'financial' => 'Finance Department',
            'money' => 'Finance Department',
            'cost' => 'Finance Department',
            'billing' => 'Finance Department',
            
            // Registry Keywords
            'results' => 'Registry Department',
            'certificate' => 'Registry Department',
            'transcript' => 'Registry Department',
            'registration' => 'Registry Department',
            'graduation' => 'Registry Department',
            'records' => 'Registry Department',
            'academic' => 'Registry Department',
            'student' => 'Registry Department',
            'course' => 'Registry Department',
            'grade' => 'Registry Department',
            
            // Library Keywords
            'library' => 'Library Department',
            'book' => 'Library Department',
            'journal' => 'Library Department',
            'research' => 'Library Department',
            'study' => 'Library Department',
            'database' => 'Library Department',
            'borrow' => 'Library Department',
            'return' => 'Library Department',
            
            // Administration Keywords
            'admin' => 'Administration Department',
            'office' => 'Administration Department',
            'document' => 'Administration Department',
            'form' => 'Administration Department',
            'application' => 'Administration Department',
            'appointment' => 'Administration Department',
            
            // Student Affairs Keywords
            'accommodation' => 'Student Affairs Department',
            'hostel' => 'Student Affairs Department',
            'housing' => 'Student Affairs Department',
            'counseling' => 'Student Affairs Department',
            'welfare' => 'Student Affairs Department',
            'student life' => 'Student Affairs Department',
            
            // Procurement Keywords
            'procurement' => 'Procurement Department',
            'purchase' => 'Procurement Department',
            'tender' => 'Procurement Department',
            'supplier' => 'Procurement Department',
            'contract' => 'Procurement Department',
            'vendor' => 'Procurement Department',
        ];
    }

    /**
     * Get routing statistics
     */
    public function getRoutingStats(): array
    {
        return [
            'total_routed' => Ticket::whereNotNull('auto_assigned_at')->count(),
            'category_based' => Ticket::where('routing_method', 'category_based')->count(),
            'keyword_based' => Ticket::where('routing_method', 'keyword_based')->count(),
            'priority_based' => Ticket::where('routing_method', 'priority_based')->count(),
            'avg_confidence' => Ticket::whereNotNull('routing_confidence')->avg('routing_confidence'),
            'avg_processing_time' => Ticket::whereNotNull('processing_time')->avg('processing_time'),
        ];
    }
}
