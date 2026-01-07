<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PipelineSeeder extends Seeder
{
    public function run()
    {
        // 1. Reset Scoring Tables to prevent duplicates
        $this->db->disableForeignKeyChecks();
        $this->db->table('opportunity_criteria_scores')->truncate();
        $this->db->table('opportunity_scores')->truncate();
        $this->db->table('scoring_criteria')->truncate();
        $this->db->table('scoring_models')->truncate();
        $this->db->enableForeignKeyChecks();

        // 2. Seed Scoring Models
        $scoringModels = [
            [
                'name'        => 'Standard B2B Tech Evaluation',
                'description' => 'Default scoring model for B2B technology opportunities',
                'active_flag' => 1,
                'criteria'    => [
                    ['name' => 'Market Size', 'weight' => 20.00, 'max_score' => 10],
                    ['name' => 'Strategic Fit', 'weight' => 30.00, 'max_score' => 10],
                    ['name' => 'Financial Viability', 'weight' => 30.00, 'max_score' => 10],
                    ['name' => 'Team Capability', 'weight' => 20.00, 'max_score' => 10],
                ]
            ],
            [
                'name'        => 'SaaS Growth Potential',
                'description' => 'Evaluation for high-growth SaaS startups',
                'active_flag' => 1,
                'criteria'    => [
                    ['name' => 'ARR Growth Rate', 'weight' => 40.00, 'max_score' => 10],
                    ['name' => 'Churn Rate', 'weight' => 30.00, 'max_score' => 10],
                    ['name' => 'Product Market Fit', 'weight' => 30.00, 'max_score' => 10],
                ]
            ],
            [
                'name'        => 'Enterprise Service Contract',
                'description' => 'Risk assessment for large service contracts',
                'active_flag' => 1,
                'criteria'    => [
                    ['name' => 'Contract Value', 'weight' => 25.00, 'max_score' => 10],
                    ['name' => 'SLA Complexity', 'weight' => 25.00, 'max_score' => 10],
                    ['name' => 'Resource Availability', 'weight' => 25.00, 'max_score' => 10],
                    ['name' => 'Client Credit Score', 'weight' => 25.00, 'max_score' => 10],
                ]
            ]
        ];

        foreach ($scoringModels as $model) {
            $modelData = [
                'name' => $model['name'], 
                'description' => $model['description'], 
                'active_flag' => $model['active_flag']
            ];
            $this->db->table('scoring_models')->insert($modelData);
            $modelId = $this->db->insertID();

            foreach ($model['criteria'] as $criteria) {
                $criteria['scoring_model_id'] = $modelId;
                $this->db->table('scoring_criteria')->insert($criteria);
            }
        }

        // 3. Seed Opportunities
        $opportunities = [
            [
                'name'            => 'Project Phoenix Expansion',
                'client_name'     => 'Acme Corp',
                'segment'         => 'Enterprise', // Added
                'origin_source'   => 'Referral', // Added
                'estimated_value' => 500000.00,
                'base_win_probability' => 60, // Fixed
                'current_stage'   => 'technical_eval', // Fixed
                'expected_start_date' => date('Y-m-d', strtotime('+3 months')),
                'owner_id'        => 1, // Added
                'currency_id'     => 1, // Added
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Global Logistics Overhaul',
                'client_name'     => 'GlobalFine',
                'segment'         => 'Mid-Market',
                'origin_source'   => 'Inbound',
                'estimated_value' => 1200000.00,
                'base_win_probability' => 85, // Fixed
                'current_stage'   => 'negotiation', // Fixed
                'expected_start_date' => date('Y-m-d', strtotime('+1 month')),
                'owner_id'        => 1,
                'currency_id'     => 1,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'AI Customer Support Pilot',
                'client_name'     => 'TechStart Inc',
                'segment'         => 'Mid-Market',
                'origin_source'   => 'Outbound',
                'estimated_value' => 150000.00,
                'base_win_probability' => 20, // Fixed
                'current_stage'   => 'prospect', // Fixed
                'expected_start_date' => date('Y-m-d', strtotime('+6 months')),
                'owner_id'        => 1,
                'currency_id'     => 1,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
             [
                'name'            => 'Smart City Infrastructure',
                'client_name'     => 'Metro City',
                'segment'         => 'Government',
                'origin_source'   => 'Tender',
                'estimated_value' => 3000000.00,
                'base_win_probability' => 40, 
                'current_stage'   => 'qualified', 
                'expected_start_date' => date('Y-m-d', strtotime('+5 months')),
                'owner_id'        => 1,
                'currency_id'     => 1,
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            // New Data for Kanban Testing
            [
                'name'            => 'Cloud Migration Strategy',
                'client_name'     => 'FinTech Solutions',
                'segment'         => 'Financial',
                'origin_source'   => 'Referral',
                'estimated_value' => 750000.00,
                'base_win_probability' => 30,
                'current_stage'   => 'prospect',
                'expected_start_date' => date('Y-m-d', strtotime('+2 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'IoT Sensor Network',
                'client_name'     => 'AgriTech Co',
                'segment'         => 'Agriculture',
                'origin_source'   => 'Outbound',
                'estimated_value' => 450000.00,
                'base_win_probability' => 50,
                'current_stage'   => 'qualified',
                'expected_start_date' => date('Y-m-d', strtotime('+4 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Enterprise ERP Upgrade',
                'client_name'     => 'Legacy Manufacturing',
                'segment'         => 'Industrial',
                'origin_source'   => 'Inbound',
                'estimated_value' => 2000000.00,
                'base_win_probability' => 70,
                'current_stage'   => 'technical_eval',
                'expected_start_date' => date('Y-m-d', strtotime('+3 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Cybersecurity Audit',
                'client_name'     => 'HealthPlus',
                'segment'         => 'Healthcare',
                'origin_source'   => 'Partner',
                'estimated_value' => 120000.00,
                'base_win_probability' => 90,
                'current_stage'   => 'negotiation',
                'expected_start_date' => date('Y-m-d', strtotime('+1 month')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Mobile App Development',
                'client_name'     => 'StartupX',
                'segment'         => 'Tech',
                'origin_source'   => 'Event',
                'estimated_value' => 80000.00,
                'base_win_probability' => 95,
                'current_stage'   => 'approved',
                'expected_start_date' => date('Y-m-d', strtotime('+2 weeks')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Data Lake Implementation',
                'client_name'     => 'RetailGiant',
                'segment'         => 'Retail',
                'origin_source'   => 'Tender',
                'estimated_value' => 1500000.00,
                'base_win_probability' => 25,
                'current_stage'   => 'prospect',
                'expected_start_date' => date('Y-m-d', strtotime('+5 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'HR Portal Modernization',
                'client_name'     => 'StaffingPro',
                'segment'         => 'Services',
                'origin_source'   => 'Inbound',
                'estimated_value' => 300000.00,
                'base_win_probability' => 45,
                'current_stage'   => 'qualified',
                'expected_start_date' => date('Y-m-d', strtotime('+3 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Blockchain Prototype',
                'client_name'     => 'CryptoBank',
                'segment'         => 'Finance',
                'origin_source'   => 'Outbound',
                'estimated_value' => 500000.00,
                'base_win_probability' => 65,
                'current_stage'   => 'technical_eval',
                'expected_start_date' => date('Y-m-d', strtotime('+4 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'VR Training Module',
                'client_name'     => 'AutoMakers',
                'segment'         => 'Automotive',
                'origin_source'   => 'Referral',
                'estimated_value' => 250000.00,
                'base_win_probability' => 80,
                'current_stage'   => 'negotiation',
                'expected_start_date' => date('Y-m-d', strtotime('+2 months')),
                'owner_id'        => 1, 'currency_id' => 1, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('opportunities')->insertBatch($opportunities);
        $hrOppId = $this->db->insertID(); // Assuming sequential insert, this gets the last one. 
        // Logic to get specific ID might be needed if not sequential or batch behavior differs.
        // Actually insertBatch returns number of rows.
        // Let's query for 'HR Portal Modernization' to be safe.
        $hrOpp = $this->db->table('opportunities')->where('name', 'HR Portal Modernization')->get()->getRowArray();

        if ($hrOpp) {
            $feasibilityData = [
                'opportunity_id' => $hrOpp['id'],
                'scope_summary' => 'Modernize the legacy HR portal with a new React-based frontend and microservices backend.',
                'technical_analysis' => json_encode('Current system is monolithic. Proposed architecture uses Docker/K8s. High compatibility with existing IDM.'),
                'financial_analysis' => json_encode('Estimated cost: $150k. ROI expected within 18 months due to reduced maintenance and license fees.'),
                'operational_analysis' => json_encode('Minimal downtime expected during switchover. Training required for HR staff.'),
                'risks_summary' => 'Data migration from legacy Oracle DB poses slight data integrity risk.',
                'recommendation' => 'Proceed',
                'status' => 'Approved',
                'version_number' => 1
            ];
            $this->db->table('feasibility_studies')->insert($feasibilityData);
        }

        // 4. Seed Stage History for the first opportunity
        $firstOppId = $this->db->insertID() - 3; // Rough guess, or we can fetch. simpler to just fetch
        $allOpps = $this->db->table('opportunities')->get()->getResultArray();

        foreach ($allOpps as $opp) {
            $historyData = [
                'opportunity_id' => $opp['id'],
                'stage_name'     => $opp['current_stage'],
                'entered_at'     => date('Y-m-d H:i:s'),
                'changed_by'     => 1, // Assuming admin user ID 1
                'comment'        => 'Initial stage set by seeder'
            ];
            $this->db->table('stage_history')->insert($historyData);
        }
    }
}
