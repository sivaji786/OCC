<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PoolManagementSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Capital Pools
        $pools = [
            [
                'name' => 'Global Infrastructure Fund',
                'description' => 'Funding for large-scale infra projects.',
                'currency' => 'USD',
                'source_type' => 'Fund', // Added
                'committed_amount' => 100000000.00, // total_capacity -> committed_amount
                'available_amount' => 85000000.00,
                'status' => 'Active',
                // 'manager_id' => 1, // Doesn't exist
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Tech Innovation Seed Pool',
                'description' => 'High-risk high-reward tech startups.',
                'currency' => 'USD',
                'source_type' => 'InternalCash', // Added
                'committed_amount' => 20000000.00, // total_capacity -> committed_amount
                'available_amount' => 15000000.00,
                'status' => 'Active',
                // 'manager_id' => 1, // Doesn't exist
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        foreach ($pools as $pool) {
            $existing = $db->table('capital_pools')->where('name', $pool['name'])->get()->getRow();
            if (!$existing) {
                $db->table('capital_pools')->insert($pool);
            }
        }

        // 2. Investment Mandates
        $mandates = [
            [
                'pool_id' => 1,
                'name' => 'Green Energy Requirement',
                'description' => 'At least 30% must be in renewable energy.',
                'sector_focus' => json_encode(['Renewable Energy', 'Clean Tech']),
                'min_ticket_size' => 1000000.00,
                'max_ticket_size' => 50000000.00,
            ],
            [
                'pool_id' => 1,
                'name' => 'North America Infrastructure',
                'description' => 'Focus on transport and logistics in NA.',
                'sector_focus' => json_encode(['Logistics', 'Transport']),
                'min_ticket_size' => 5000000.00,
                'max_ticket_size' => 100000000.00,
            ],
            [
                'pool_id' => 2,
                'name' => 'SaaS Seed Stage',
                'description' => 'Early stage B2B SaaS companies.',
                'sector_focus' => json_encode(['Software', 'SaaS', 'AI']),
                'min_ticket_size' => 100000.00,
                'max_ticket_size' => 2000000.00,
            ],
            [
                'pool_id' => 2,
                'name' => 'FinTech Disruption',
                'description' => 'Blockchain and decentralized finance applications.',
                'sector_focus' => json_encode(['FinTech', 'Blockchain']),
                'min_ticket_size' => 250000.00,
                'max_ticket_size' => 3000000.00,
            ]
        ];

        foreach ($mandates as $mandate) {
            $existingMandate = $db->table('investment_mandates')
                ->where('pool_id', $mandate['pool_id'])
                ->where('name', $mandate['name'])
                ->get()->getRow();
            if (!$existingMandate) {
                $db->table('investment_mandates')->insert($mandate);
            }
        }

        // 3. Investment Opportunities (Deal Flow)
        $opportunities = [
            [
                'pool_id' => 1, // Need to make sure migration doesn't link this. Migration: related_project_id, related_external_deal_id. NO pool_id in opportunity table? YES. Opportunity is independent, Deployment Plan links it to Pool. Remove pool_id here.
                'title' => 'Solar Farm Project Alpha', // name -> title
                'description' => '500MW solar plant in Nevada. Expected IRR: 15.5%', // Put IRR in description
                // 'expected_irr' => 15.5,
                'estimated_investment_amount' => 12000000.00, // required_capital -> estimated_investment_amount
                'stage' => 'DueDiligence',
                // 'status' => 'Active', // No status, stage implies it.
            ],
            [
                'pool_id' => 2,
                'title' => 'QuantumOps Series A',
                'description' => 'Quantum computing SaaS platform. Expected IRR: 45.0%',
                // 'expected_irr' => 45.0,
                'estimated_investment_amount' => 3000000.00,
                'stage' => 'InitialScreening', // Evaluation -> InitialScreening
                // 'status' => 'Active',
            ]
        ];

        foreach ($opportunities as $opp) {
            if(isset($opp['pool_id'])) unset($opp['pool_id']); // Remove it as column doesn't exist
            
            $existing = $db->table('investment_opportunities')->where('title', $opp['title'])->get()->getRow();
            if (!$existing) {
                $db->table('investment_opportunities')->insert($opp);
            }
        }

        // 4. Deployment Plans
        // Using existing Opportunity ID 1
        $opp = $db->table('investment_opportunities')->where('title', 'Solar Farm Project Alpha')->get()->getRow();
        if ($opp) {
            $existingPlan = $db->table('deployment_plans')->where('investment_opportunity_id', $opp->id)->get()->getRow();
            if (!$existingPlan) {
                $db->table('deployment_plans')->insert([
                    'investment_opportunity_id' => $opp->id,
                    'capital_pool_id' => 1, // Infrastructure Fund
                    'planned_deployment_amount' => 5000000.00, // allocation_amount -> planned_deployment_amount
                    'planned_deployment_date' => date('Y-m-d', strtotime('+30 days')), // deployment_date -> planned_deployment_date
                    'status' => 'Planned',
                    // 'approval_status' => 'Pending'
                ]);
            }
        }
    }
}
