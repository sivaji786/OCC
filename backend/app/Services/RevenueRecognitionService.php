<?php

namespace App\Services;

use App\Models\ContractModel;
use App\Models\RevenueRecognitionModel;
use App\Services\JournalAutomationService;

class RevenueRecognitionService
{
    protected $contractModel;
    protected $recognitionModel;
    protected $journalService;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
        $this->recognitionModel = new RevenueRecognitionModel();
        $this->journalService = new JournalAutomationService();
    }

    /**
     * Calculate recognized revenue for a period
     */
    public function recognizeRevenue($contractId, $period)
    {
        $contract = $this->contractModel->find($contractId);
        if (!$contract) return false;

        $amount = 0;
        $type = 'FixedStraightLine';

        if ($contract['contract_type'] === 'TimeMaterial') {
            // Recognize revenue as billed/invoiced
            // This is handled by invoice posting usually, but if we need accruals:
            // Fetch unbilled hours * rate (Mocking logic needed)
            $type = 'TimeMaterial';
        } elseif ($contract['contract_type'] === 'Fixed') {
            // Straight-line over duration OR % completion
            // Implementing Straight-line for now
            $start = strtotime($contract['start_date']);
            $end = strtotime($contract['end_date']);
            $totalMonths = $this->monthDiff($start, $end);
            
            if ($totalMonths > 0) {
                $monthlyAmount = $contract['total_value'] / $totalMonths;
                $amount = round($monthlyAmount, 2);
            }
        }

        return ['amount' => $amount, 'type' => $type];
    }
    
    // Helper
    private function monthDiff($start, $end) {
        $startYear = date('Y', $start);
        $startMonth = date('n', $start);
        $endYear = date('Y', $end);
        $endMonth = date('n', $end);
        return (($endYear - $startYear) * 12) + ($endMonth - $startMonth) + 1; // Inclusive
    }
    
    /**
     * Run recognition for all active contracts (Batch)
     */
    public function runBatchRecognition($period) // YYYY-MM
    {
        $contracts = $this->contractModel->where('status', 'Active')->findAll();
        $results = [];
        
        foreach ($contracts as $contract) {
             // Logic to check if already recognized for this period would go here
             $existing = $this->recognitionModel
                 ->where('contract_id', $contract['id'])
                 ->where('period', $period)
                 ->first();
                 
             if ($existing) continue;

             $calculation = $this->recognizeRevenue($contract['id'], $period);
             $amount = $calculation['amount'] ?? 0;
             
             if ($amount > 0) {
                 // Create Recognition Record
                 $recId = $this->recognitionModel->insert([
                     'contract_id' => $contract['id'],
                     'period' => $period,
                     'amount' => $amount,
                     'recognition_type' => $calculation['type'],
                     'created_at' => date('Y-m-d H:i:s')
                 ]);
                 
                 // Generate Journal (Accrued Revenue / Unbilled AR)
                 // Assuming createRevenueJournal exists or we use generic journal creation
                 // $journal = $this->journalService->createRevenueJournal($contract['id'], $amount, $period);
                 
                 $results[] = [
                     'contract_id' => $contract['id'],
                     'amount' => $amount,
                     'period' => $period,
                     'status' => 'Recognized'
                 ];
             }
        }
        return $results;
    }
}
