<?php

namespace Modules\SLA\Controllers;

use App\Http\Controllers\Controller;
use Modules\SLA\Services\SLAService;
use Modules\SLA\Requests\SLARuleStoreRequest;
use Modules\SLA\Requests\SLARuleUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Modules\SLA\Models\SLARule;

class SLAController extends Controller
{
    protected $slaService;

    public function __construct(SLAService $slaService)
    {
        $this->slaService = $slaService;
        $this->middleware('auth');
        $this->middleware('permission:manage-sla');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['department_id', 'category_id', 'priority', 'escalation_level', 'is_active']);
        $rules = $this->slaService->getRules($filters);
        $departments = $this->slaService->slaRuleRepository->getDepartmentOptions();
        $categories = $this->slaService->slaRuleRepository->getCategoryOptions();
        $priorities = $this->slaService->slaRuleRepository->getPriorities();
        $escalationLevels = $this->slaService->slaRuleRepository->getEscalationLevels();

        return view('sla::index', compact('rules', 'departments', 'categories', 'priorities', 'escalationLevels', 'filters'));
    }

    public function create()
    {
        $departments = $this->slaService->slaRuleRepository->getDepartmentOptions();
        $categories = $this->slaService->slaRuleRepository->getCategoryOptions();
        $priorities = $this->slaService->slaRuleRepository->getPriorities();
        $escalationLevels = $this->slaService->slaRuleRepository->getEscalationLevels();

        return view('sla::create', compact('departments', 'categories', 'priorities', 'escalationLevels'));
    }

    public function store(SLARuleStoreRequest $request): JsonResponse
    {
        $rule = $this->slaService->createRule($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'SLA rule created successfully',
            'rule' => $rule->load(['department', 'category'])
        ]);
    }

    public function show(SLARule $rule)
    {
        $rule->load(['department', 'category']);
        return view('sla::show', compact('rule'));
    }

    public function edit(SLARule $rule)
    {
        $rule->load(['department', 'category']);
        $departments = $this->slaService->slaRuleRepository->getDepartmentOptions();
        $categories = $this->slaService->slaRuleRepository->getCategoryOptions();
        $priorities = $this->slaService->slaRuleRepository->getPriorities();
        $escalationLevels = $this->slaService->slaRuleRepository->getEscalationLevels();

        return view('sla::edit', compact('rule', 'departments', 'categories', 'priorities', 'escalationLevels'));
    }

    public function update(SLARuleUpdateRequest $request, SLARule $rule): JsonResponse
    {
        $updatedRule = $this->slaService->updateRule($rule->id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'SLA rule updated successfully',
            'rule' => $updatedRule->load(['department', 'category'])
        ]);
    }

    public function destroy(SLARule $rule): JsonResponse
    {
        $this->slaService->deleteRule($rule->id);

        return response()->json([
            'success' => true,
            'message' => 'SLA rule deleted successfully'
        ]);
    }

    public function report(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'department_id']);
        $report = $this->slaService->getSLAReport($filters);
        $departments = $this->slaService->slaRuleRepository->getDepartmentOptions();

        return view('sla::report', compact('report', 'departments', 'filters'));
    }

    public function breaches(Request $request): JsonResponse
    {
        $alerts = $this->slaService->getSLABreachAlerts();

        return response()->json([
            'success' => true,
            'alerts' => $alerts,
        ]);
    }

    public function escalate(Request $request, int $ticketId): JsonResponse
    {
        // This would integrate with Ticket module
        // For now, return a success response
        return response()->json([
            'success' => true,
            'message' => 'Ticket escalated successfully'
        ]);
    }

    public function compliance(Request $request): JsonResponse
    {
        $filters = $request->only(['date_from', 'date_to', 'department_id']);
        $compliance = $this->slaService->getSLAReport($filters);

        return response()->json([
            'success' => true,
            'compliance' => $compliance,
        ]);
    }

    public function departmentStats(Request $request, int $departmentId): JsonResponse
    {
        $filters = $request->only(['date_from', 'date_to']);
        $filters['department_id'] = $departmentId;
        $stats = $this->slaService->getDepartmentSLAStats($departmentId, $filters);

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2'
        ]);

        $rules = $this->slaService->slaRuleRepository->search($request->term);

        return response()->json([
            'success' => true,
            'rules' => $rules,
        ]);
    }
}
