<?php

namespace Modules\Analytics\Controllers;

use App\Http\Controllers\Controller;
use Modules\Analytics\Services\PredictiveAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PredictiveInsightsController extends Controller
{
    protected $predictiveService;

    public function __construct(PredictiveAnalyticsService $predictiveService)
    {
        $this->predictiveService = $predictiveService;
        $this->middleware('auth');
    }

    /**
     * Predictive Insights Dashboard
     */
    public function dashboard()
    {
        // Only admins and super admins can access predictive insights
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            abort(403, 'Access denied. Admin only.');
        }

        return view('analytics.predictive-insights.dashboard');
    }

    /**
     * 🔮 Trend Detection API
     */
    public function trendDetection(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $trends = $this->predictiveService->detectTrends();
        return response()->json($trends);
    }

    /**
     * 🔮 Peak Period Analysis API
     */
    public function peakPeriodAnalysis(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $peakPeriods = $this->predictiveService->analyzePeakPeriods();
        return response()->json($peakPeriods);
    }

    /**
     * 🔮 Common Issues Detection API
     */
    public function commonIssuesDetection(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $commonIssues = $this->predictiveService->detectCommonIssues();
        return response()->json($commonIssues);
    }

    /**
     * 🚀 Volume Prediction API
     */
    public function volumePrediction(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $daysAhead = $request->get('days_ahead', 30);
        $predictions = $this->predictiveService->predictTicketVolume($daysAhead);
        return response()->json($predictions);
    }

    /**
     * 🎯 Department Performance Prediction API
     */
    public function departmentPerformancePrediction(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $predictions = $this->predictiveService->predictDepartmentPerformance();
        return response()->json($predictions);
    }

    /**
     * 🔍 Anomaly Detection API
     */
    public function anomalyDetection(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $anomalies = $this->predictiveService->detectAnomalies();
        return response()->json($anomalies);
    }

    /**
     * 📊 Comprehensive Predictive Dashboard Data
     */
    public function comprehensiveInsights(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $insights = [
            'trends' => $this->predictiveService->detectTrends(),
            'peak_periods' => $this->predictiveService->analyzePeakPeriods(),
            'common_issues' => $this->predictiveService->detectCommonIssues(),
            'volume_predictions' => $this->predictiveService->predictTicketVolume(30),
            'department_predictions' => $this->predictiveService->predictDepartmentPerformance(),
            'anomalies' => $this->predictiveService->detectAnomalies(),
        ];

        return response()->json($insights);
    }
}
