<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CostCenterModel;
use App\Models\ExpenseModel;
use App\Services\JournalAutomationService;
use App\Services\OverheadAllocationService;

class Cost extends ResourceController
{
    protected $costCenterModel;
    protected $expenseModel;
    protected $journalService;
    protected $overheadService;

    public function __construct()
    {
        $this->costCenterModel = new CostCenterModel();
        $this->expenseModel = new ExpenseModel();
        $this->journalService = new JournalAutomationService();
        $this->overheadService = new OverheadAllocationService();
    }

    // --- Cost Centers ---

    public function getCostCenters()
    {
        $data = $this->costCenterModel->findAll();
        return $this->respond($data);
    }

    public function createCostCenter()
    {
        $data = $this->request->getJSON(true);
        if ($this->costCenterModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->costCenterModel->errors());
    }

    // --- Expenses ---

    public function getExpenses()
    {
        $data = $this->expenseModel->findAll();
        return $this->respond($data);
    }

    public function createExpense()
    {
        $data = $this->request->getJSON(true);
        
        // Workflow Integration
        $workflowService = new \App\Services\WorkflowService();
        // Assuming 'amount' and 'category' are present. If not, default to 0/'General' or let validation fail later.
        $amount = $data['amount'] ?? 0;
        $category = $data['category'] ?? 'General'; // Field might differ based on frontend
        
        // Override status based on workflow
        $data['status'] = $workflowService->getInitialExpenseStatus($amount, $category);
        
        if ($this->expenseModel->insert($data)) {
            $expenseId = $this->expenseModel->getInsertID();
            
            // Auto-generate GL journal if status is 'Approved' (e.g. low amount auto-approval)
            if ($data['status'] === 'Approved') {
                $journal = $this->journalService->createJournalFromExpense($expenseId);
                
                if ($journal) {
                    $this->expenseModel->update($expenseId, ['linked_journal_id' => $journal['journal_id']]);
                }
            }
            
            return $this->respondCreated(array_merge($data, ['id' => $expenseId]));
        }
        return $this->failValidationErrors($this->expenseModel->errors());
    }

    // --- Overhead Allocation ---

    public function allocateOverheads()
    {
        $data = $this->request->getJSON(true);
        $period = $data['period'] ?? date('Y-m'); // Default to current month
        $basis = $data['basis'] ?? 'Headcount';
        
        $result = $this->overheadService->allocateOverheads($period, $basis);
        
        return $this->respond($result);
    }

    public function updateExpenseStatus($id = null)
    {
        $data = $this->request->getJSON(true);
        $status = $data['status'] ?? null;
        
        if (!$status) {
            return $this->fail('Status is required');
        }

        $expense = $this->expenseModel->find($id);
        $oldStatus = $expense['status'];
        
        if ($this->expenseModel->update($id, ['status' => $status])) {
            // Auto-generate GL journal when expense is Approved
            if ($status === 'Approved' && $oldStatus !== 'Approved') {
                $journal = $this->journalService->createJournalFromExpense($id);
                
                if ($journal) {
                    $this->expenseModel->update($id, ['linked_journal_id' => $journal['journal_id']]);
                }
            }
            
            return $this->respond(['status' => 'updated']);
        }
        return $this->failValidationErrors($this->expenseModel->errors());
    }
    // --- Procurement ---

    public function getProcurementRequests()
    {
        $procurementModel = new \App\Models\ProcurementRequestModel();
        $data = $procurementModel->findAll();
        return $this->respond($data);
    }

    public function createProcurementRequest()
    {
        $procurementModel = new \App\Models\ProcurementRequestModel();
        $data = $this->request->getJSON(true);
        if ($procurementModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($procurementModel->errors());
    }

    public function updateProcurementRequestStatus($id = null)
    {
        $procurementModel = new \App\Models\ProcurementRequestModel();
        $data = $this->request->getJSON(true);
        
        if (!$id) {
            return $this->fail('ID is required');
        }

        if (!isset($data['status'])) {
             return $this->fail('Status is required');
        }

        if ($procurementModel->update($id, ['status' => $data['status']])) {
            return $this->respond(['status' => 'updated']);
        }
         return $this->failValidationErrors($procurementModel->errors());
    }
}
