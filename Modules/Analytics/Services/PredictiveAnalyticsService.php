<?php

namespace Modules\Analytics\Services;

use Modules\Ticket\Models\Ticket;
use Modules\Department\Models\Department;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PredictiveAnalyticsService
{
    /**
     * 🔮 Trend Detection - Analyze patterns over time
     */
    public function detectTrends(): array
    {
        $trends = [];
        
        // Analyze ticket trends by category over time
        $categoryTrends = $this->analyzeCategoryTrends();
        $trends['category_trends'] = $categoryTrends;
        
        // Analyze department workload trends
        $departmentTrends = $this->analyzeDepartmentTrends();
        $trends['department_trends'] = $departmentTrends;
        
        // Analyze seasonal patterns
        $seasonalPatterns = $this->analyzeSeasonalPatterns();
        $trends['seasonal_patterns'] = $seasonalPatterns;
        
        // Generate insights and recommendations
        $insights = $this->generateTrendInsights($trends);
        $trends['insights'] = $insights;
        
        return $trends;
    }

    /**
     * 🔮 Peak Period Analysis - Identify high-volume periods
     */
    public function analyzePeakPeriods(): array
    {
        $peakPeriods = [];
        
        // Daily patterns
        $dailyPatterns = $this->analyzeDailyPatterns();
        $peakPeriods['daily_patterns'] = $dailyPatterns;
        
        // Weekly patterns
        $weeklyPatterns = $this->analyzeWeeklyPatterns();
        $peakPeriods['weekly_patterns'] = $weeklyPatterns;
        
        // Monthly patterns
        $monthlyPatterns = $this->analyzeMonthlyPatterns();
        $peakPeriods['monthly_patterns'] = $monthlyPatterns;
        
        // Academic calendar patterns
        $academicPatterns = $this->analyzeAcademicPatterns();
        $peakPeriods['academic_patterns'] = $academicPatterns;
        
        // Generate staffing recommendations
        $staffingRecommendations = $this->generateStaffingRecommendations($peakPeriods);
        $peakPeriods['staffing_recommendations'] = $staffingRecommendations;
        
        return $peakPeriods;
    }

    /**
     * 🔮 Common Issues Detection - Identify frequent problems
     */
    public function detectCommonIssues(): array
    {
        $commonIssues = [];
        
        // Issue frequency analysis
        $issueFrequency = $this->analyzeIssueFrequency();
        $commonIssues['frequency_analysis'] = $issueFrequency;
        
        // Problem clustering
        $problemClusters = $this->clusterSimilarProblems();
        $commonIssues['problem_clusters'] = $problemClusters;
        
        // Root cause analysis
        $rootCauses = $this->analyzeRootCauses();
        $commonIssues['root_causes'] = $rootCauses;
        
        // Generate solution recommendations
        $solutions = $this->generateSolutionRecommendations($commonIssues);
        $commonIssues['solutions'] = $solutions;
        
        return $commonIssues;
    }

    /**
     * 🚀 Predict future ticket volume
     */
    public function predictTicketVolume(int $daysAhead = 30): array
    {
        $predictions = [];
        
        // Get historical data
        $historicalData = $this->getHistoricalTicketData();
        
        // Linear regression prediction
        $linearPrediction = $this->linearRegressionPrediction($historicalData, $daysAhead);
        $predictions['linear_regression'] = $linearPrediction;
        
        // Moving average prediction
        $movingAveragePrediction = $this->movingAveragePrediction($historicalData, $daysAhead);
        $predictions['moving_average'] = $movingAveragePrediction;
        
        // Seasonal adjustment
        $seasonalPrediction = $this->seasonalAdjustmentPrediction($historicalData, $daysAhead);
        $predictions['seasonal_adjusted'] = $seasonalPrediction;
        
        // Confidence intervals
        $confidenceIntervals = $this->calculateConfidenceIntervals($predictions);
        $predictions['confidence_intervals'] = $confidenceIntervals;
        
        return $predictions;
    }

    /**
     * 🎯 Department performance prediction
     */
    public function predictDepartmentPerformance(): array
    {
        $predictions = [];
        
        foreach (Department::all() as $department) {
            $deptPrediction = $this->predictSingleDepartmentPerformance($department);
            $predictions[$department->name] = $deptPrediction;
        }
        
        return $predictions;
    }

    /**
     * 🔍 Anomaly detection
     */
    public function detectAnomalies(): array
    {
        $anomalies = [];
        
        // Volume anomalies
        $volumeAnomalies = $this->detectVolumeAnomalies();
        $anomalies['volume'] = $volumeAnomalies;
        
        // Response time anomalies
        $responseAnomalies = $this->detectResponseTimeAnomalies();
        $anomalies['response_time'] = $responseAnomalies;
        
        // SLA anomalies
        $slaAnomalies = $this->detectSLAAnomalies();
        $anomalies['sla'] = $slaAnomalies;
        
        return $anomalies;
    }

    /**
     * Private helper methods
     */
    
    private function analyzeCategoryTrends(): array
    {
        $trends = [];
        $categories = DB::table('categories')->get();
        
        foreach ($categories as $category) {
            // Get last 90 days of data
            $data = Ticket::where('category_id', $category->id)
                ->where('created_at', '>=', Carbon::now()->subDays(90))
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
            
            if ($data->count() < 7) continue; // Skip if insufficient data
            
            // Calculate trend direction and strength
            $trendStrength = $this->calculateTrendStrength($data);
            $trendDirection = $trendStrength > 0 ? 'increasing' : 'decreasing';
            
            // Detect specific patterns
            $patterns = $this->detectPatterns($data);
            
            $trends[$category->name] = [
                'trend_direction' => $trendDirection,
                'trend_strength' => abs($trendStrength),
                'patterns' => $patterns,
                'recent_average' => $data->take(7)->avg('count'),
                'overall_average' => $data->avg('count'),
                'insight' => $this->generateCategoryInsight($category->name, $trendDirection, $patterns)
            ];
        }
        
        return $trends;
    }
    
    private function analyzeDepartmentTrends(): array
    {
        $trends = [];
        
        foreach (Department::all() as $department) {
            $data = Ticket::where('department_id', $department->id)
                ->where('created_at', '>=', Carbon::now()->subDays(90))
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get();
            
            if ($data->count() < 7) continue;
            
            $trendStrength = $this->calculateTrendStrength($data);
            $patterns = $this->detectPatterns($data);
            
            // Calculate performance metrics
            $avgResolutionTime = $this->getDepartmentAvgResolutionTime($department->id);
            $slaCompliance = $this->getDepartmentSLACompliance($department->id);
            
            $trends[$department->name] = [
                'trend_direction' => $trendStrength > 0 ? 'increasing' : 'decreasing',
                'trend_strength' => abs($trendStrength),
                'patterns' => $patterns,
                'avg_resolution_time' => $avgResolutionTime,
                'sla_compliance' => $slaCompliance,
                'workload_trend' => $this->analyzeWorkloadTrend($department->id),
                'insight' => $this->generateDepartmentInsight($department->name, $trendStrength, $avgResolutionTime, $slaCompliance)
            ];
        }
        
        return $trends;
    }
    
    private function analyzeSeasonalPatterns(): array
    {
        $patterns = [];
        
        // Analyze by month
        $monthlyData = Ticket::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $patterns['monthly'] = $monthlyData->map(function($data) {
            return [
                'month' => Carbon::create()->month($data->month)->format('F'),
                'count' => $data->count,
                'percentage' => ($data->count / $monthlyData->sum('count')) * 100
            ];
        });
        
        // Analyze by day of week
        $weeklyData = Ticket::selectRaw('DAYOFWEEK(created_at) as day_of_week, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonth())
            ->groupBy('day_of_week')
            ->orderBy('day_of_week')
            ->get();
        
        $patterns['weekly'] = $weeklyData->map(function($data) {
            return [
                'day' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$data->day_of_week - 1],
                'count' => $data->count,
                'percentage' => ($data->count / $weeklyData->sum('count')) * 100
            ];
        });
        
        // Analyze by hour of day
        $hourlyData = Ticket::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonth())
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
        
        $patterns['hourly'] = $hourlyData->map(function($data) {
            return [
                'hour' => $data->hour . ':00',
                'count' => $data->count,
                'percentage' => ($data->count / $hourlyData->sum('count')) * 100
            ];
        });
        
        return $patterns;
    }
    
    private function analyzeDailyPatterns(): array
    {
        return Ticket::selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonth())
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function($data) {
                return [
                    'hour' => $data->hour,
                    'count' => $data->count,
                    'peak_hour' => $data->count > 50 // Threshold for peak hour
                ];
            });
    }
    
    private function analyzeWeeklyPatterns(): array
    {
        return Ticket::selectRaw('DAYOFWEEK(created_at) as day_of_week, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonths(3))
            ->groupBy('day_of_week')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function($data) {
                return [
                    'day' => ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][$data->day_of_week - 1],
                    'count' => $data->count,
                    'peak_day' => $data->count > 100 // Threshold for peak day
                ];
            });
    }
    
    private function analyzeMonthlyPatterns(): array
    {
        return Ticket::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('count', 'desc')
            ->get()
            ->map(function($data) {
                return [
                    'month' => Carbon::create()->month($data->month)->format('F'),
                    'count' => $data->count,
                    'peak_month' => $data->count > 200 // Threshold for peak month
                ];
            });
    }
    
    private function analyzeAcademicPatterns(): array
    {
        $patterns = [];
        
        // Define academic periods
        $currentMonth = Carbon::now()->month;
        
        if ($currentMonth >= 8 && $currentMonth <= 12) {
            $patterns['current_period'] = 'First Semester';
            $patterns['characteristics'] = 'High volume due to registration and mid-term issues';
        } elseif ($currentMonth >= 1 && $currentMonth <= 5) {
            $patterns['current_period'] = 'Second Semester';
            $patterns['characteristics'] = 'Moderate volume with exam-period spikes';
        } else {
            $patterns['current_period'] = 'Summer Break';
            $patterns['characteristics'] = 'Low volume, mainly maintenance and preparation';
        }
        
        // Analyze ticket types by academic period
        $patterns['ticket_types'] = $this->analyzeTicketTypesByPeriod();
        
        return $patterns;
    }
    
    private function analyzeIssueFrequency(): array
    {
        $frequency = [];
        
        // Most common keywords in ticket descriptions
        $keywords = $this->extractCommonKeywords();
        $frequency['keywords'] = $keywords;
        
        // Most common categories
        $categories = DB::table('categories')
            ->join('tickets', 'categories.id', '=', 'tickets.category_id')
            ->selectRaw('categories.name, COUNT(tickets.id) as count')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
        
        $frequency['categories'] = $categories->map(function($cat) {
            return [
                'name' => $cat->name,
                'count' => $cat->count,
                'percentage' => ($cat->count / Ticket::count()) * 100
            ];
        });
        
        // Most common issues by department
        $frequency['by_department'] = $this->analyzeCommonIssuesByDepartment();
        
        return $frequency;
    }
    
    private function extractCommonKeywords(): array
    {
        $descriptions = Ticket::where('created_at', '>=', Carbon::now()->subDays(30))
            ->pluck('description');
        
        $wordCount = [];
        
        foreach ($descriptions as $description) {
            $words = str_word_count(strtolower($description), 1);
            foreach ($words as $word) {
                if (strlen($word) > 3 && !in_array($word, ['the', 'and', 'for', 'are', 'with', 'not', 'you', 'that', 'this', 'have', 'from', 'they', 'been', 'has', 'had', 'was', 'were', 'will', 'would', 'could', 'should'])) {
                    $wordCount[$word] = ($wordCount[$word] ?? 0) + 1;
                }
            }
        }
        
        arsort($wordCount);
        
        return array_slice($wordCount, 0, 20, true);
    }
    
    private function analyzeCommonIssuesByDepartment(): array
    {
        $issues = [];
        
        foreach (Department::all() as $department) {
            $deptIssues = Ticket::where('department_id', $department->id)
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->join('categories', 'tickets.category_id', '=', 'categories.id')
                ->selectRaw('categories.name, COUNT(tickets.id) as count')
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get();
            
            $issues[$department->name] = $deptIssues->toArray();
        }
        
        return $issues;
    }
    
    private function clusterSimilarProblems(): array
    {
        $clusters = [];
        
        // Cluster by keywords
        $keywordClusters = [
            'password_issues' => ['password', 'reset', 'login', 'access', 'forgot'],
            'network_issues' => ['internet', 'wifi', 'network', 'connection', 'slow'],
            'hardware_issues' => ['computer', 'laptop', 'printer', 'broken', 'not working'],
            'software_issues' => ['software', 'install', 'update', 'error', 'crash'],
            'account_issues' => ['account', 'email', 'student', 'registration', 'profile'],
            'facility_issues' => ['room', 'classroom', 'building', 'maintenance', 'clean'],
            'academic_issues' => ['course', 'grade', 'transcript', 'exam', 'result']
        ];
        
        foreach ($keywordClusters as $clusterName => $keywords) {
            $clusterTickets = Ticket::where(function($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $query->orWhere('description', 'like', '%' . $keyword . '%');
                }
            })->where('created_at', '>=', Carbon::now()->subDays(30))->count();
            
            $clusters[$clusterName] = [
                'count' => $clusterTickets,
                'keywords' => $keywords,
                'percentage' => ($clusterTickets / Ticket::where('created_at', '>=', Carbon::now()->subDays(30))->count()) * 100
            ];
        }
        
        return $clusters;
    }
    
    private function analyzeRootCauses(): array
    {
        $causes = [];
        
        // Analyze recurring issues
        $recurringIssues = $this->findRecurringIssues();
        $causes['recurring_issues'] = $recurringIssues;
        
        // Analyze time-based patterns
        $timePatterns = $this->analyzeTimeBasedPatterns();
        $causes['time_patterns'] = $timePatterns;
        
        // Analyze department-specific issues
        $departmentIssues = $this->analyzeDepartmentSpecificIssues();
        $causes['department_issues'] = $departmentIssues;
        
        return $causes;
    }
    
    private function generateTrendInsights(array $trends): array
    {
        $insights = [];
        
        // Category trend insights
        foreach ($trends['category_trends'] as $category => $trend) {
            if ($trend['trend_strength'] > 0.3) {
                $insights[] = [
                    'type' => 'trend_alert',
                    'category' => $category,
                    'message' => $trend['insight'],
                    'severity' => $trend['trend_strength'] > 0.6 ? 'high' : 'medium',
                    'recommendation' => $this->generateTrendRecommendation($category, $trend)
                ];
            }
        }
        
        // Department trend insights
        foreach ($trends['department_trends'] as $department => $trend) {
            if ($trend['sla_compliance'] < 80) {
                $insights[] = [
                    'type' => 'sla_warning',
                    'department' => $department,
                    'message' => "SLA compliance below threshold at {$trend['sla_compliance']}%",
                    'severity' => 'high',
                    'recommendation' => 'Review department processes and consider additional resources'
                ];
            }
        }
        
        return $insights;
    }
    
    private function generateStaffingRecommendations(array $peakPeriods): array
    {
        $recommendations = [];
        
        // Peak hour recommendations
        $peakHours = $peakPeriods['daily_patterns']->where('peak_hour', true);
        if ($peakHours->isNotEmpty()) {
            $recommendations[] = [
                'type' => 'staffing',
                'period' => 'daily',
                'insight' => 'Peak hours detected: ' . $peakHours->pluck('hour')->implode(', '),
                'recommendation' => 'Schedule additional staff during peak hours',
                'impact' => 'Reduce response times by up to 40%'
            ];
        }
        
        // Peak day recommendations
        $peakDays = $peakPeriods['weekly_patterns']->where('peak_day', true);
        if ($peakDays->isNotEmpty()) {
            $recommendations[] = [
                'type' => 'staffing',
                'period' => 'weekly',
                'insight' => 'Peak days: ' . $peakDays->pluck('day')->implode(', '),
                'recommendation' => 'Increase staffing on peak days',
                'impact' => 'Improve service coverage during high-demand periods'
            ];
        }
        
        // Academic period recommendations
        if (isset($peakPeriods['academic_patterns'])) {
            $recommendations[] = [
                'type' => 'staffing',
                'period' => 'academic',
                'insight' => $peakPeriods['academic_patterns']['current_period'] . ': ' . $peakPeriods['academic_patterns']['characteristics'],
                'recommendation' => 'Adjust staffing levels based on academic calendar',
                'impact' => 'Optimize resource allocation throughout the year'
            ];
        }
        
        return $recommendations;
    }
    
    private function generateSolutionRecommendations(array $commonIssues): array
    {
        $solutions = [];
        
        // Password reset solution
        if (isset($commonIssues['problem_clusters']['password_issues']) && $commonIssues['problem_clusters']['password_issues']['percentage'] > 20) {
            $solutions[] = [
                'issue' => 'High volume of password reset requests',
                'current_impact' => $commonIssues['problem_clusters']['password_issues']['percentage'] . '% of tickets',
                'solution' => 'Implement self-service password reset system',
                'expected_reduction' => '60-80% reduction in password-related tickets',
                'implementation_effort' => 'Medium',
                'roi' => 'High - immediate impact on user satisfaction'
            ];
        }
        
        // Network issues solution
        if (isset($commonIssues['problem_clusters']['network_issues']) && $commonIssues['problem_clusters']['network_issues']['percentage'] > 15) {
            $solutions[] = [
                'issue' => 'Frequent network connectivity problems',
                'current_impact' => $commonIssues['problem_clusters']['network_issues']['percentage'] . '% of tickets',
                'solution' => 'Upgrade network infrastructure and improve monitoring',
                'expected_reduction' => '40-60% reduction in network-related tickets',
                'implementation_effort' => 'High',
                'roi' => 'High - improves productivity for all users'
            ];
        }
        
        return $solutions;
    }
    
    private function calculateTrendStrength($data): float
    {
        if ($data->count() < 2) return 0;
        
        $values = $data->pluck('count')->toArray();
        $n = count($values);
        
        if ($n < 2) return 0;
        
        $sumX = array_sum(range(0, $n - 1));
        $sumY = array_sum($values);
        $sumXY = 0;
        $sumX2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sumXY += $i * $values[$i];
            $sumX2 += $i * $i;
        }
        
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        
        return $slope;
    }
    
    private function detectPatterns($data): array
    {
        $patterns = [];
        $values = $data->pluck('count')->toArray();
        
        // Detect weekly patterns
        if (count($values) >= 7) {
            $weeklyPattern = $this->detectWeeklyPattern($values);
            if ($weeklyPattern) {
                $patterns[] = $weeklyPattern;
            }
        }
        
        // Detect spikes
        $spikes = $this->detectSpikes($values);
        if (!empty($spikes)) {
            $patterns['spikes'] = $spikes;
        }
        
        return $patterns;
    }
    
    private function generateCategoryInsight(string $category, string $trend, array $patterns): string
    {
        if ($trend === 'increasing') {
            return "Category '{$category}' shows an increasing trend. Consider allocating more resources or investigating root causes.";
        } else {
            return "Category '{$category}' shows a decreasing trend, which may indicate successful process improvements.";
        }
    }
    
    private function generateDepartmentInsight(string $department, float $trend, float $resolutionTime, float $slaCompliance): string
    {
        $insight = "Department '{$department}' ";
        
        if ($trend > 0.3) {
            $insight .= "is experiencing increasing workload ";
        } elseif ($trend < -0.3) {
            $insight .= "shows decreasing workload ";
        } else {
            $insight .= "maintains stable workload ";
        }
        
        if ($slaCompliance < 80) {
            $insight .= "with SLA compliance concerns ({$slaCompliance}%). ";
        } else {
            $insight .= "with good SLA compliance ({$slaCompliance}%). ";
        }
        
        if ($resolutionTime > 24) {
            $insight .= "Resolution time needs improvement ({$resolutionTime} hours).";
        } else {
            $insight .= "Resolution time is acceptable ({$resolutionTime} hours).";
        }
        
        return $insight;
    }
    
    private function getHistoricalTicketData(): array
    {
        return Ticket::where('created_at', '>=', Carbon::now()->subDays(90))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('count')
            ->toArray();
    }
    
    private function linearRegressionPrediction(array $data, int $daysAhead): array
    {
        $n = count($data);
        if ($n < 2) return [];
        
        $sumX = array_sum(range(0, $n - 1));
        $sumY = array_sum($data);
        $sumXY = 0;
        $sumX2 = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $sumXY += $i * $data[$i];
            $sumX2 += $i * $i;
        }
        
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumX2 - $sumX * $sumX);
        $intercept = ($sumY - $slope * $sumX) / $n;
        
        $predictions = [];
        for ($i = 0; $i < $daysAhead; $i++) {
            $predictions[$i] = max(0, $intercept + $slope * ($n + $i));
        }
        
        return $predictions;
    }
    
    private function movingAveragePrediction(array $data, int $daysAhead, int $period = 7): array
    {
        $predictions = [];
        $window = array_slice($data, -$period);
        $average = array_sum($window) / count($window);
        
        for ($i = 0; $i < $daysAhead; $i++) {
            $predictions[$i] = max(0, $average);
        }
        
        return $predictions;
    }
    
    private function seasonalAdjustmentPrediction(array $data, int $daysAhead): array
    {
        // Simple seasonal adjustment based on day of week patterns
        $dayOfWeekPatterns = [];
        
        for ($i = 0; $i < min(7, count($data)); $i++) {
            $dayOfWeek = Carbon::now()->subDays(7 - $i)->dayOfWeek;
            $dayOfWeekPatterns[$dayOfWeek] = $data[count($data) - 7 + $i] ?? 0;
        }
        
        $predictions = [];
        for ($i = 0; $i < $daysAhead; $i++) {
            $dayOfWeek = Carbon::now()->addDays($i)->dayOfWeek;
            $baseValue = array_sum($data) / count($data);
            $seasonalFactor = isset($dayOfWeekPatterns[$dayOfWeek]) ? $dayOfWeekPatterns[$dayOfWeek] / $baseValue : 1;
            $predictions[$i] = max(0, $baseValue * $seasonalFactor);
        }
        
        return $predictions;
    }
    
    private function calculateConfidenceIntervals(array $predictions): array
    {
        $intervals = [];
        
        foreach ($predictions as $method => $values) {
            if (empty($values)) continue;
            
            $mean = array_sum($values) / count($values);
            $stdDev = sqrt(array_sum(array_map(function($x) use ($mean) { return pow($x - $mean, 2); }, $values)) / count($values));
            
            $intervals[$method] = [
                'lower' => max(0, $mean - 1.96 * $stdDev),
                'upper' => $mean + 1.96 * $stdDev,
                'confidence' => 95
            ];
        }
        
        return $intervals;
    }
    
    private function getDepartmentAvgResolutionTime(int $departmentId): float
    {
        return Ticket::where('department_id', $departmentId)
            ->whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->avg(DB::raw('TIMESTAMPDIFF(HOUR, created_at, resolved_at)')) ?? 0;
    }
    
    private function getDepartmentSLACompliance(int $departmentId): float
    {
        $total = Ticket::where('department_id', $departmentId)
            ->whereNotNull('sla_response_deadline')
            ->count();
            
        if ($total === 0) return 100;
        
        $withinSLA = Ticket::where('department_id', $departmentId)
            ->whereNotNull('sla_response_deadline')
            ->where(function($query) {
                $query->whereNull('first_response_at')
                      ->orWhere('first_response_at', '<=', DB::raw('sla_response_deadline'));
            })
            ->count();
            
        return ($withinSLA / $total) * 100;
    }
    
    private function analyzeWorkloadTrend(int $departmentId): string
    {
        $recent = Ticket::where('department_id', $departmentId)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();
            
        $previous = Ticket::where('department_id', $departmentId)
            ->where('created_at', '>=', Carbon::now()->subDays(14))
            ->where('created_at', '<', Carbon::now()->subDays(7))
            ->count();
            
        if ($previous === 0) return 'stable';
        
        $change = (($recent - $previous) / $previous) * 100;
        
        if ($change > 20) return 'increasing_rapidly';
        elseif ($change > 5) return 'increasing';
        elseif ($change < -20) return 'decreasing_rapidly';
        elseif ($change < -5) return 'decreasing';
        else return 'stable';
    }
    
    private function generateTrendRecommendation(string $category, array $trend): string
    {
        if ($trend['trend_direction'] === 'increasing') {
            return "Consider reviewing processes for '{$category}' category and allocating additional resources to handle the increasing workload.";
        }
        return "Monitor '{$category}' category trends to ensure continued improvement.";
    }
    
    private function analyzeTicketTypesByPeriod(): array
    {
        return [
            'registration_period' => [
                'common_issues' => ['Account creation', 'Password reset', 'Course registration'],
                'volume_multiplier' => 2.5
            ],
            'exam_period' => [
                'common_issues' => ['System access', 'Result viewing', 'Transcript requests'],
                'volume_multiplier' => 1.8
            ],
            'regular_period' => [
                'common_issues' => ['General inquiries', 'Technical support', 'Administrative tasks'],
                'volume_multiplier' => 1.0
            ]
        ];
    }
    
    private function findRecurringIssues(): array
    {
        // Find tickets with similar descriptions that occur repeatedly
        $recurring = DB::select("
            SELECT description, COUNT(*) as count 
            FROM tickets 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY description 
            HAVING count > 3 
            ORDER BY count DESC 
            LIMIT 10
        ");
        
        return collect($recurring)->map(function($item) {
            return [
                'description' => substr($item->description, 0, 100) . '...',
                'frequency' => $item->count,
                'impact' => $item->count > 5 ? 'high' : 'medium'
            ];
        })->toArray();
    }
    
    private function analyzeTimeBasedPatterns(): array
    {
        return [
            'morning_spike' => $this->hasMorningSpike(),
            'afternoon_spike' => $this->hasAfternoonSpike(),
            'end_of_week_spike' => $this->hasEndOfWeekSpike(),
            'beginning_of_month_spike' => $this->hasBeginningOfMonthSpike()
        ];
    }
    
    private function analyzeDepartmentSpecificIssues(): array
    {
        $issues = [];
        
        foreach (Department::all() as $department) {
            $topIssues = Ticket::where('department_id', $department->id)
                ->where('created_at', '>=', Carbon::now()->subDays(30))
                ->join('categories', 'tickets.category_id', '=', 'categories.id')
                ->selectRaw('categories.name, COUNT(tickets.id) as count')
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('count', 'desc')
                ->limit(3)
                ->get();
                
            $issues[$department->name] = $topIssues->toArray();
        }
        
        return $issues;
    }
    
    private function hasMorningSpike(): bool
    {
        $morningCount = Ticket::whereRaw('HOUR(created_at) BETWEEN 8 AND 10')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();
            
        $totalDaily = Ticket::where('created_at', '>=', Carbon::now()->subDays(30))
            ->count() / 30;
            
        return $morningCount > ($totalDaily * 0.3); // More than 30% of daily tickets in morning
    }
    
    private function hasAfternoonSpike(): bool
    {
        $afternoonCount = Ticket::whereRaw('HOUR(created_at) BETWEEN 14 AND 16')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();
            
        $totalDaily = Ticket::where('created_at', '>=', Carbon::now()->subDays(30))
            ->count() / 30;
            
        return $afternoonCount > ($totalDaily * 0.25);
    }
    
    private function hasEndOfWeekSpike(): bool
    {
        $fridayCount = Ticket::whereRaw('DAYOFWEEK(created_at) = 6') // Friday
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->count();
            
        $avgDaily = Ticket::where('created_at', '>=', Carbon::now()->subDays(30))
            ->count() / 30;
            
        return $fridayCount > ($avgDaily * 1.5);
    }
    
    private function hasBeginningOfMonthSpike(): bool
    {
        $firstWeekCount = Ticket::whereRaw('DAY(created_at) <= 7')
            ->where('created_at', '>=', Carbon::now()->subMonths(3))
            ->count();
            
        $avgWeekly = Ticket::where('created_at', '>=', Carbon::now()->subMonths(3))
            ->count() / 12;
            
        return $firstWeekCount > ($avgWeekly * 1.3);
    }
    
    private function detectWeeklyPattern(array $values): ?array
    {
        if (count($values) < 14) return null;
        
        $pattern = true;
        $weeklyAvg = [];
        
        // Calculate weekly averages
        for ($week = 0; $week < floor(count($values) / 7); $week++) {
            $weekStart = $week * 7;
            $weekEnd = min(($week + 1) * 7, count($values));
            $weekSlice = array_slice($values, $weekStart, $weekEnd - $weekStart);
            $weeklyAvg[] = array_sum($weekSlice) / count($weekSlice);
        }
        
        // Check if there's a consistent pattern
        if (count($weeklyAvg) >= 2) {
            $variance = $this->calculateVariance($weeklyAvg);
            $mean = array_sum($weeklyAvg) / count($weeklyAvg);
            
            if ($variance / ($mean * $mean) < 0.1) { // Low variance indicates pattern
                return [
                    'type' => 'weekly_pattern',
                    'description' => 'Consistent weekly pattern detected',
                    'strength' => 1 - ($variance / ($mean * $mean))
                ];
            }
        }
        
        return null;
    }
    
    private function detectSpikes(array $values): array
    {
        $spikes = [];
        $mean = array_sum($values) / count($values);
        $stdDev = sqrt($this->calculateVariance($values));
        
        foreach ($values as $index => $value) {
            if ($value > $mean + 2 * $stdDev) { // More than 2 standard deviations
                $spikes[] = [
                    'day' => $index,
                    'value' => $value,
                    'severity' => $value > $mean + 3 * $stdDev ? 'extreme' : 'high'
                ];
            }
        }
        
        return $spikes;
    }
    
    private function calculateVariance(array $values): float
    {
        $mean = array_sum($values) / count($values);
        return array_sum(array_map(function($x) use ($mean) { return pow($x - $mean, 2); }, $values)) / count($values);
    }
    
    private function predictSingleDepartmentPerformance(Department $department): array
    {
        $historicalData = Ticket::where('department_id', $department->id)
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        if ($historicalData->count() < 7) {
            return [
                'prediction' => 'insufficient_data',
                'confidence' => 0
            ];
        }
        
        $values = $historicalData->pluck('count')->toArray();
        $predictions = $this->linearRegressionPrediction($values, 7);
        
        $avgResolutionTime = $this->getDepartmentAvgResolutionTime($department->id);
        $slaCompliance = $this->getDepartmentSLACompliance($department->id);
        
        return [
            'predicted_volume' => array_sum($predictions) / count($predictions),
            'trend_direction' => $this->calculateTrendStrength($historicalData) > 0 ? 'increasing' : 'decreasing',
            'current_resolution_time' => $avgResolutionTime,
            'predicted_resolution_time' => $avgResolutionTime * 1.1, // Assume 10% increase
            'current_sla_compliance' => $slaCompliance,
            'predicted_sla_compliance' => max(70, $slaCompliance - 5), // Assume slight decrease
            'confidence' => 0.75,
            'recommendations' => $this->generateDepartmentRecommendations($department->name, $avgResolutionTime, $slaCompliance)
        ];
    }
    
    private function generateDepartmentRecommendations(string $department, float $resolutionTime, float $slaCompliance): array
    {
        $recommendations = [];
        
        if ($resolutionTime > 24) {
            $recommendations[] = "Implement process improvements to reduce resolution time below 24 hours";
        }
        
        if ($slaCompliance < 85) {
            $recommendations[] = "Focus on improving response times to meet SLA requirements";
        }
        
        if ($resolutionTime > 48) {
            $recommendations[] = "Consider adding more staff or providing additional training";
        }
        
        return $recommendations;
    }
    
    private function detectVolumeAnomalies(): array
    {
        $anomalies = [];
        
        $dailyData = Ticket::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $values = $dailyData->pluck('count')->toArray();
        $mean = array_sum($values) / count($values);
        $stdDev = sqrt($this->calculateVariance($values));
        
        foreach ($dailyData as $data) {
            if ($data->count > $mean + 2 * $stdDev) {
                $anomalies[] = [
                    'date' => $data->date,
                    'value' => $data->count,
                    'type' => 'high_volume',
                    'severity' => $data->count > $mean + 3 * $stdDev ? 'extreme' : 'moderate'
                ];
            }
        }
        
        return $anomalies;
    }
    
    private function detectResponseTimeAnomalies(): array
    {
        $anomalies = [];
        
        $responseTimes = Ticket::whereNotNull('first_response_at')
            ->whereNotNull('created_at')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at) as response_time')
            ->pluck('response_time')
            ->toArray();
            
        if (empty($responseTimes)) return $anomalies;
        
        $mean = array_sum($responseTimes) / count($responseTimes);
        $stdDev = sqrt($this->calculateVariance($responseTimes));
        
        // Find tickets with unusually high response times
        $slowResponses = Ticket::whereNotNull('first_response_at')
            ->whereNotNull('created_at')
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->selectRaw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at) as response_time, ticket_number, title')
            ->havingRaw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at) > ?', [$mean + 2 * $stdDev])
            ->orderBy('response_time', 'desc')
            ->limit(10)
            ->get();
            
        foreach ($slowResponses as $response) {
            $anomalies[] = [
                'ticket_number' => $response->ticket_number,
                'title' => $response->title,
                'response_time' => $response->response_time,
                'type' => 'slow_response',
                'severity' => $response->response_time > $mean + 3 * $stdDev ? 'extreme' : 'moderate'
            ];
        }
        
        return $anomalies;
    }
    
    private function detectSLAAnomalies(): array
    {
        $anomalies = [];
        
        $slaViolations = Ticket::whereNotNull('sla_response_deadline')
            ->whereNotNull('first_response_at')
            ->where('first_response_at', '>', DB::raw('sla_response_deadline'))
            ->where('created_at', '>=', Carbon::now()->subDays(30))
            ->select('ticket_number', 'title', 'department_id', 'sla_response_deadline', 'first_response_at')
            ->with('department')
            ->get();
            
        foreach ($slaViolations as $violation) {
            $delay = $violation->first_response_at->diffInMinutes($violation->sla_response_deadline);
            
            $anomalies[] = [
                'ticket_number' => $violation->ticket_number,
                'title' => $violation->title,
                'department' => $violation->department->name,
                'delay_minutes' => $delay,
                'type' => 'sla_violation',
                'severity' => $delay > 240 ? 'extreme' : 'moderate' // 4+ hours is extreme
            ];
        }
        
        return $anomalies;
    }
}
