<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CapitalManagementSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Capital Requests
        $requests = [
            [
                'request_number' => 'CR-2026-001',
                'title' => 'New Manufacturing Plant Unit B',
                'description' => 'Expansion of production line for Q3 targets.',
                'requester_id' => 1,
                'department_id' => 1, // Note: Schema doesn't have department_id, check if it's in logic or ignore. Migration didn't show it? Migration: requester_id, related_project_id, category. It DOES NOT have department_id. Remove it.
                'requested_amount' => 5000000.00, // amount -> requested_amount
                'currency' => 'USD',
                // 'priority' => 'High', // Migration doesn't have priority? It has rationale, status, category. Remove priority.
                'status' => 'UnderReview', // Pending -> UnderReview
                'rationale' => 'ROI expected within 3 years.', // justification -> rationale
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'request_number' => 'CR-2026-002',
                'title' => 'IT Infrastructure Upgrade',
                'description' => 'Upgrading server farm and network hardware.',
                'requester_id' => 1,
                // 'department_id' => 2,
                'requested_amount' => 150000.00,
                'currency' => 'USD',
                // 'priority' => 'Medium',
                'status' => 'Draft',
                'rationale' => 'Current EOL reached.',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'request_number' => 'CR-2026-003',
                'title' => 'R&D Project: AI Analysis',
                'description' => 'Seed funding for AI project.',
                'requester_id' => 1,
                // 'department_id' => 3,
                'requested_amount' => 750000.00,
                'currency' => 'USD',
                // 'priority' => 'Critical',
                'status' => 'Approved',
                'rationale' => 'Strategic initiative.',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        foreach ($requests as $req) {
            // Unset keys that don't exist if I left them above for referenced
             if(isset($req['department_id'])) unset($req['department_id']);
             if(isset($req['priority'])) unset($req['priority']);

            $existing = $db->table('capital_requests')->where('request_number', $req['request_number'])->get()->getRow();
            if ($existing) {
                $reqId = $existing->id;
            } else {
                $db->table('capital_requests')->insert($req);
                $reqId = $db->insertID();
            }

            // Add workflow steps checks
            if ($req['status'] === 'Approved') {
                $step1 = $db->table('capital_request_workflow_steps')->where(['capital_request_id' => $reqId, 'step_name' => 'Request'])->get()->getRow();
                if (!$step1) {
                    $db->table('capital_request_workflow_steps')->insert([
                        'capital_request_id' => $reqId, // request_id -> capital_request_id
                        'step_name' => 'Request',
                        'status' => 'Completed',
                        'assigned_to' => 1, // approver_id -> assigned_to
                        'comments' => 'Submitted',
                        // 'created_at' => date('Y-m-d H:i:s'), // Column doesn't exist
                        'started_at' => date('Y-m-d H:i:s'),
                        'completed_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                
                $step2 = $db->table('capital_request_workflow_steps')->where(['capital_request_id' => $reqId, 'step_name' => 'FinancialAnalysis'])->get()->getRow();
                if (!$step2) {
                    $db->table('capital_request_workflow_steps')->insert([
                        'capital_request_id' => $reqId,
                        'step_name' => 'FinancialAnalysis',
                        'status' => 'Completed',
                        'assigned_to' => 1,
                        'comments' => 'Approved by CFO',
                        // 'created_at' => date('Y-m-d H:i:s'), // Column doesn't exist
                        'started_at' => date('Y-m-d H:i:s'),
                        'completed_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        // 2. Capital Allocations (for the approved request)
        $approvedReq = $db->table('capital_requests')->where('status', 'Approved')->get()->getRow();
        if ($approvedReq) {
            $db->table('capital_allocations')->insert([
                'capital_request_id' => $approvedReq->id, // request_id -> capital_request_id
                'allocation_date' => date('Y-m-d'),
                'approved_amount' => 750000.00, // amount_allocated -> approved_amount
                'capex_amount' => 750000.00,
                // 'funding_source' => 'Internal Reserves',
                'status' => 'Committed', // Active -> Committed
                // 'notes' => 'Full allocation granted.',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // 3. Investment Performance (Mock)
        if ($approvedReq) {
            $db->table('investment_performance_records')->insert([
                // 'investment_id' => 1, 
                'capital_request_id' => $approvedReq->id,
                'period_date' => date('Y-m-d'), // report_date -> period_date
                'roi_percentage' => 5.5,
                // 'npv' => 10000.00,
                // 'irr' => 12.0,
                'notes' => 'Initial performance indicators positive.',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

    }
}
