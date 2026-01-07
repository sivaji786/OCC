<?php

namespace App\Services;

use App\Models\CostCenterModel;
use App\Models\OverheadAllocationModel;
use App\Models\ExpenseModel;
use App\Services\JournalAutomationService;

class OverheadAllocationService
{
    protected $allocationModel;
    protected $costCenterModel;
    protected $expenseModel;
    protected $journalService;

    public function __construct()
    {
        $this->allocationModel = new OverheadAllocationModel();
        $this->costCenterModel = new CostCenterModel();
        $this->expenseModel = new ExpenseModel();
        $this->journalService = new JournalAutomationService();
    }

    /**
     * Calculate and allocate overheads for a period
     * 
     * @param string $period YYYY-MM
     * @param string $basis 'Headcount', 'Revenue', 'SqFootage' (Simplified default)
     */
    public function allocateOverheads($period, $basis = 'Headcount')
    {
        // 1. Identify "Pool" Cost Centers (Indirect Costs)
        // In real app, this would be a flag on CostCenter. Assuming type='Indirect'
        $poolCenters = $this->costCenterModel->where('type', 'Indirect')->findAll();
        
        $allocations = [];
        $totalAllocated = 0;

        foreach ($poolCenters as $pool) {
            // Get total expenses for this pool in the period
            $totalExpense = $this->getExpenseTotal($pool['id'], $period);
            
            if ($totalExpense <= 0) continue;

            // 2. Identify "Target" Cost Centers (Direct/Profit Centers)
            $targets = $this->costCenterModel->where('type', 'Direct')->findAll();
            $totalDrivers = 0;
            $drivers = [];

            // Calculate total driver value (e.g. total headcount)
            foreach ($targets as $target) {
                // Mock driver values. In real app, fetch from stats table.
                $driverValue = $this->getDriverValue($target, $basis); 
                $totalDrivers += $driverValue;
                $drivers[$target['id']] = $driverValue;
            }

            if ($totalDrivers == 0) continue; // Avoid div by zero

            // 3. Allocate
            foreach ($targets as $target) {
                $driverValue = $drivers[$target['id']];
                $ratio = $driverValue / $totalDrivers;
                $amount = round($totalExpense * $ratio, 2);

                if ($amount > 0) {
                    $periodDate = $period . '-01'; // First day of month
                    $data = [
                        'source_cost_center_id' => $pool['id'],
                        'target_cost_center_id' => $target['id'],
                        'amount' => $amount,
                        'allocation_date' => date('Y-m-t', strtotime($periodDate)), // End of month
                        'basis_used' => $basis
                    ];

                    $this->allocationModel->insert($data);
                    $allocationId = $this->allocationModel->getInsertID();

                    // Auto-generate Journal Logic
                    // Credit Indirect Cost Center (Overhead Clearing), Debit Direct Cost Center
                    $journal = $this->journalService->createJournalFromOverheadAllocation($allocationId);
                    
                    if ($journal) {
                        $this->allocationModel->update($allocationId, ['linked_journal_id' => $journal['journal_id']]);
                    }

                    $allocations[] = $data;
                    $totalAllocated += $amount;
                }
            }
        }

        return [
            'period' => $period,
            'total_allocated' => $totalAllocated,
            'allocations_count' => count($allocations),
            'basis' => $basis
        ];
    }

    private function getExpenseTotal($costCenterId, $period)
    {
        $start = $period . '-01';
        $end = date('Y-m-t', strtotime($start));

        $result = $this->expenseModel
            ->where('cost_center_id', $costCenterId)
            ->where('expense_date >=', $start)
            ->where('expense_date <=', $end)
            ->selectSum('amount')
            ->first();

        return $result['amount'] ?? 0;
    }

    private function getDriverValue($costCenter, $basis)
    {
        // Mock logic. Real implementation would look up metrics table.
        // E.g. Sales Department has 50 people, IT has 20...
        if ($basis === 'Headcount') {
            return rand(5, 50); 
        } elseif ($basis === 'Revenue') {
            return rand(100000, 1000000);
        }
        return 1; // Equal split
    }
}
