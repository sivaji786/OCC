<?php

namespace App\Services;

use App\Models\CapitalPoolModel;
use App\Models\InvestmentMandateModel;
use App\Models\CapitalRequestModel;
use App\Models\DeploymentPlanModel;
use App\Models\InvestmentProposalsModel;

class CapitalAllocationService
{
    protected $poolModel;
    protected $mandateModel;
    protected $requestModel;
    protected $deploymentPlanModel;

    public function __construct()
    {
        $this->poolModel = new CapitalPoolModel();
        $this->mandateModel = new InvestmentMandateModel();
        $this->requestModel = new CapitalRequestModel();
        $this->deploymentPlanModel = new DeploymentPlanModel();
    }

    /**
     * Suggest optimal allocation for a capital request
     */
    public function suggestAllocation($requestId)
    {
        $request = $this->requestModel->find($requestId);
        if (!$request) {
            return ['error' => 'Capital Request not found'];
        }

        $amountNeeded = $request['requested_amount'];
        $currency = $request['currency'];
        $category = $request['category']; // CAPEX, OPEX

        // Get all active pools with matching currency
        $pools = $this->poolModel
            ->where('status', 'Active')
            ->where('currency', $currency)
            ->where('available_amount >=', $amountNeeded)
            ->findAll();

        $suggestions = [];

        foreach ($pools as $pool) {
            $score = 0;
            $fitReasons = [];
            $concerns = [];

            // 1. Availability Score (0-30)
            // Higher availabilty ratio is better
            $utilization = ($pool['committed_amount'] / $pool['total_amount']) * 100;
            if ($utilization < 50) $score += 30;
            elseif ($utilization < 75) $score += 20;
            else $score += 10;
            
            $fitReasons[] = "Pool utilization is " . round($utilization) . "%";

            // 2. Mandate Check (0-40)
            $mandates = $this->mandateModel->where('pool_id', $pool['id'])->findAll();
            $mandateFit = false;

            if (empty($mandates)) {
                // Generic pool (e.g. general cash)
                $score += 20;
                $fitReasons[] = "General pool (no specific mandates)";
            } else {
                foreach ($mandates as $mandate) {
                    $mandateScore = $this->checkMandateFit($mandate, $request);
                    if ($mandateScore > 0) {
                        $score += $mandateScore;
                        $mandateFit = true;
                        $fitReasons[] = "Matches mandate: " . $mandate['name'];
                    }
                }
            }

            // 3. Source Preference (0-30)
            // Prefer Internal Cash for OPEX, Funds/Credit for CAPEX/Investments
            if ($category === 'OPEX' && $pool['source_type'] === 'InternalCash') {
                $score += 30;
                $fitReasons[] = "Preferred source for OPEX";
            } elseif ($category === 'CAPEX' && in_array($pool['source_type'], ['Fund', 'CreditLine'])) {
                $score += 30;
                $fitReasons[] = "Preferred source for CAPEX";
            } else {
                $score += 10;
            }

            $suggestions[] = [
                'pool_id' => $pool['id'],
                'pool_name' => $pool['name'],
                'available_amount' => $pool['available_amount'],
                'fit_score' => $score, // Max 100
                'reasons' => $fitReasons,
                'concerns' => $concerns
            ];
        }

        // Sort by score desc
        usort($suggestions, function($a, $b) {
            return $b['fit_score'] <=> $a['fit_score'];
        });

        return $suggestions;
    }

    /**
     * Calculate mandate fit score
     */
    private function checkMandateFit($mandate, $request)
    {
        $score = 0;
        $criteria = json_decode($mandate['sector_focus'] ?? '[]', true);
        
        // Simple sector matching (assuming request has related project/investment with sector)
        // For now, returning generic match score
        
        // Check ticket size
        if ($request['requested_amount'] >= $mandate['min_ticket_size'] && 
            ($mandate['max_ticket_size'] == 0 || $request['requested_amount'] <= $mandate['max_ticket_size'])) {
            $score += 20;
        }

        // Check risk profile (mock implementation)
        $score += 20;

        return $score;
    }

    /**
     * Check for over-commitments in a pool
     */
    public function detectOverCommitments($poolId)
    {
        $pool = $this->poolModel->find($poolId);
        if (!$pool) return false;

        $totalAllocated = $this->deploymentPlanModel
            ->where('capital_pool_id', $poolId)
            ->where('status !=', 'Cancelled')
            ->selectSum('planned_deployment_amount')
            ->first();
            
        $committed = $totalAllocated['planned_deployment_amount'] ?? 0;

        return [
            'total_capacity' => $pool['total_amount'],
            'committed' => $committed,
            'available' => $pool['total_amount'] - $committed,
            'is_over_committed' => $committed > $pool['total_amount'],
            'overage_amount' => max(0, $committed - $pool['total_amount'])
        ];
    }
}
