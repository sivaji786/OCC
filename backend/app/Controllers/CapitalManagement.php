<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CapitalRequestModel;
use App\Models\CapitalRequestWorkflowStepModel;
use App\Models\CapitalRequestStatusHistoryModel;
use App\Models\CapitalAllocationModel;
use App\Services\NotificationService;
use App\Services\CapitalAllocationService;
use CodeIgniter\API\ResponseTrait;

class CapitalManagement extends ResourceController
{
    use ResponseTrait;

    protected $capitalRequestModel;
    protected $workflowStepModel;
    protected $statusHistoryModel;
    protected $allocationModel;
    protected $performanceModel;
    protected $notificationService;
    protected $allocationService;

    public function __construct()
    {
        $this->capitalRequestModel = new CapitalRequestModel();
        $this->workflowStepModel = new CapitalRequestWorkflowStepModel();
        $this->statusHistoryModel = new CapitalRequestStatusHistoryModel();
        $this->allocationModel = new CapitalAllocationModel();
        $this->performanceModel = new InvestmentPerformanceRecordModel();
        $this->notificationService = new NotificationService();
        $this->allocationService = new CapitalAllocationService();
    }

    /**
     * List Capital Requests
     */
    public function index()
    {
        $requests = $this->capitalRequestModel->findAll();
        // Ideally, we should join with requester (user), workflow status, etc.
        // For now, returning raw data.
        return $this->respond($requests);
    }

    /**
     * Get single Capital Request detail
     */
    public function show($id = null)
    {
        $request = $this->capitalRequestModel->find($id);
        if (!$request) {
            return $this->failNotFound('Capital Request not found');
        }

        // Fetch related data
        $workflowSteps = $this->workflowStepModel->where('capital_request_id', $id)->findAll();
        $allocation = $this->allocationModel->where('capital_request_id', $id)->first();
        $statusHistory = $this->statusHistoryModel->getHistory($id);
        
        $response = [
            'request' => $request,
            'workflow_steps' => $workflowSteps,
            'allocation' => $allocation,
            'status_history' => $statusHistory
        ];

        return $this->respond($response);
    }

    /**
     * Create a new Capital Request
     */
    public function create()
    {
        $data = $this->request->getJSON(true);
        
        // Auto-generate request number if not provided
        if (empty($data['request_number'])) {
            $data['request_number'] = 'CR-' . strtoupper(uniqid());
        }
        
        // Basic validation happens in Model, but we can add more robust checks here
        
        if ($this->capitalRequestModel->insert($data)) {
            $id = $this->capitalRequestModel->getInsertID();
            
            // Initialize first workflow step
            $this->workflowStepModel->insert([
                'capital_request_id' => $id,
                'step_name' => 'Request',
                'status' => 'InProgress',
                'started_at' => date('Y-m-d H:i:s'),
                'comments' => 'Initial submission'
            ]);

            return $this->respondCreated(['id' => $id, 'message' => 'Capital Request created successfully']);
        }

        return $this->fail($this->capitalRequestModel->errors());
    }

    /**
     * Update Capital Request
     */
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        
        // Prevent updating critical fields if in advanced status if needed
        
        if ($this->capitalRequestModel->update($id, $data)) {
            return $this->respond(['message' => 'Capital Request updated successfully']);
        }

        return $this->fail($this->capitalRequestModel->errors());
    }

    /**
     * Add Workflow Step / Transition Status
     */
    public function addWorkflowStep($requestId)
    {
        $data = $this->request->getJSON(true);
        $data['capital_request_id'] = $requestId;
        
        if ($this->workflowStepModel->insert($data)) {
            // Notify assigned user
            if (isset($data['assigned_to'])) {
                $this->notificationService->notifyWorkflowAssignment(
                    $data['assigned_to'],
                    'capital-request',
                    $requestId,
                    $data['step_name']
                );
            }
            
            // Update main request status if step is Approval related
            $newStatus = null;
            
            if ($data['status'] === 'Completed' && $data['step_name'] === 'Approval') {
                $newStatus = 'Approved';
            } elseif ($data['status'] === 'Rejected') {
                $newStatus = 'Rejected';
            } elseif ($data['step_name'] === 'Review' && $data['status'] === 'InProgress') {
                 $newStatus = 'Pending'; 
            }

            if ($newStatus) {
                $this->capitalRequestModel->update($requestId, ['status' => $newStatus]);
            }

            return $this->respondCreated(['message' => 'Workflow step added']);
        }

        return $this->fail($this->workflowStepModel->errors());
    }

    /**
     * Create/Update Allocation
     */
    public function allocation($requestId)
    {
        $data = $this->request->getJSON(true);
        $data['capital_request_id'] = $requestId;

        // Check if allocation exists
        $existing = $this->allocationModel->where('capital_request_id', $requestId)->first();

        if ($existing) {
            $this->allocationModel->update($existing['id'], $data);
        } else {
            $this->allocationModel->insert($data);
        }
        
        return $this->respond(['message' => 'Allocation saved']);
    }

    /**
     * Get suggested allocations for a request
     */
    public function suggestAllocation($requestId)
    {
        $suggestions = $this->allocationService->suggestAllocation($requestId);
        
        if (isset($suggestions['error'])) {
            return $this->failNotFound($suggestions['error']);
        }
        
        return $this->respond($suggestions);
    }

    /**
     * List Performance Records
     */
    public function performance()
    {
        $records = $this->performanceModel->findAll();
        
        // Format data for frontend
        $formattedData = array_map(function($record) {
            // Extract quarter from period_date (e.g., "2024-03-31" -> "2024-Q1")
            $date = new \DateTime($record['period_date']);
            $year = $date->format('Y');
            $month = (int)$date->format('m');
            $quarter = ceil($month / 3);
            
            return [
                'period' => "{$year}-Q{$quarter}",
                'invested' => (float)$record['invested_amount'],
                'return' => (float)$record['realized_return'],
                'roi' => (float)$record['roi_percentage'],
            ];
        }, $records);
        
        return $this->respond($formattedData);
    }

    /**
     * Change status of a capital request with validation
     */
    public function changeStatus($requestId)
    {
        $data = $this->request->getJSON(true);
        $newStatus = $data['status'] ?? null;
        $comments = $data['comments'] ?? '';
        $userId = $data['user_id'] ?? 1; // Should come from auth session

        if (!$newStatus) {
            return $this->fail('Status is required');
        }

        // Get current request
        $request = $this->capitalRequestModel->find($requestId);
        if (!$request) {
            return $this->failNotFound('Capital Request not found');
        }

        $currentStatus = $request['status'];

        // Validate transition
        if (!$this->capitalRequestModel->isValidTransition($currentStatus, $newStatus)) {
            return $this->fail("Invalid status transition from {$currentStatus} to {$newStatus}");
        }

        // Update status
        $this->capitalRequestModel->update($requestId, ['status' => $newStatus]);

        // Record status history
        $this->statusHistoryModel->insert([
            'capital_request_id' => $requestId,
            'from_status' => $currentStatus,
            'to_status' => $newStatus,
            'changed_by' => $userId,
            'comments' => $comments,
            'metadata' => json_encode(['ip' => $this->request->getIPAddress()]),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Auto-create workflow step based on status
        $this->autoCreateWorkflowStep($requestId, $newStatus, $userId);

        // Notify requester of status change
        if ($request['requester_id']) {
            $this->notificationService->notifyStatusChange(
                $request['requester_id'],
                'capital-request',
                $requestId,
                $currentStatus,
                $newStatus
            );
        }

        return $this->respond([
            'message' => 'Status updated successfully',
            'status' => $newStatus
        ]);
    }

    /**
     * Get status history for a request
     */
    public function statusHistory($requestId)
    {
        $history = $this->statusHistoryModel->getHistory($requestId);
        return $this->respond($history);
    }

    /**
     * Get allowed next statuses for a request
     */
    public function allowedStatuses($requestId)
    {
        $request = $this->capitalRequestModel->find($requestId);
        if (!$request) {
            return $this->failNotFound('Capital Request not found');
        }

        $allowedStatuses = $this->capitalRequestModel->getAllowedNextStatuses($request['status']);
        $statusesWithInfo = [];
        
        foreach ($allowedStatuses as $status) {
            $statusesWithInfo[] = array_merge(
                ['value' => $status],
                $this->capitalRequestModel->getStatusInfo($status)
            );
        }

        return $this->respond($statusesWithInfo);
    }

    /**
     * Auto-create workflow step based on status change
     */
    private function autoCreateWorkflowStep($requestId, $status, $userId)
    {
        $stepMapping = [
            'Submitted' => 'Request',
            'UnderReview' => 'Review',
            'FinancialAnalysis' => 'FinancialAnalysis',
            'ApprovalPending' => 'Approvals',
            'Approved' => 'Approvals',
        ];

        if (isset($stepMapping[$status])) {
            $stepName = $stepMapping[$status];
            
            // Check if step already exists
            $existingStep = $this->workflowStepModel
                ->where('capital_request_id', $requestId)
                ->where('step_name', $stepName)
                ->first();

            if (!$existingStep) {
                $this->workflowStepModel->insert([
                    'capital_request_id' => $requestId,
                    'step_name' => $stepName,
                    'status' => $status === 'Approved' ? 'Completed' : 'InProgress',
                    'assigned_to' => $userId,
                    'started_at' => date('Y-m-d H:i:s'),
                    'completed_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null,
                ]);
            } else {
                // Update existing step
                $this->workflowStepModel->update($existingStep['id'], [
                    'status' => $status === 'Approved' ? 'Completed' : 'InProgress',
                    'completed_at' => $status === 'Approved' ? date('Y-m-d H:i:s') : null,
                ]);
            }
        }
    }
}
