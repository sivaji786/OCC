<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PipelineSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Scoring Models
        $scoringModelData = [
            'name'        => 'Standard B2B Tech Evaluation',
            'description' => 'Default scoring model for B2B technology opportunities',
            'active_flag' => 1,
        ];

        $this->db->table('scoring_models')->insert($scoringModelData);
        $modelId = $this->db->insertID();

        // 2. Seed Scoring Criteria
        $criteriaData = [
            [
                'scoring_model_id' => $modelId,
                'name'             => 'Market Size',
                'weight'           => 20.00,
                'max_score'        => 10,
            ],
            [
                'scoring_model_id' => $modelId,
                'name'             => 'Strategic Fit',
                'weight'           => 30.00,
                'max_score'        => 10,
            ],
            [
                'scoring_model_id' => $modelId,
                'name'             => 'Financial Viability',
                'weight'           => 30.00,
                'max_score'        => 10,
            ],
            [
                'scoring_model_id' => $modelId,
                'name'             => 'Team Capability',
                'weight'           => 20.00,
                'max_score'        => 10,
            ],
        ];

        $this->db->table('scoring_criteria')->insertBatch($criteriaData);

        // 3. Seed Opportunities
        $opportunities = [
            [
                'name'            => 'Project Phoenix Expansion',
                'client_name'     => 'Acme Corp',
                'estimated_value' => 500000.00,
                'probability'     => 60,
                'status'          => 'technical_eval',
                'expected_close_date' => date('Y-m-d', strtotime('+3 months')),
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'Global Logistics Overhaul',
                'client_name'     => 'GlobalFine',
                'estimated_value' => 1200000.00,
                'probability'     => 85,
                'status'          => 'negotiation',
                'expected_close_date' => date('Y-m-d', strtotime('+1 month')),
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'name'            => 'AI Customer Support Pilot',
                'client_name'     => 'TechStart Inc',
                'estimated_value' => 150000.00,
                'probability'     => 20,
                'status'          => 'prospect',
                'expected_close_date' => date('Y-m-d', strtotime('+6 months')),
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
             [
                'name'            => 'Smart City Infrastructure',
                'client_name'     => 'Metro City',
                'estimated_value' => 3000000.00,
                'probability'     => 40,
                'status'          => 'qualified',
                'expected_close_date' => date('Y-m-d', strtotime('+5 months')),
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('opportunities')->insertBatch($opportunities);

        // 4. Seed Stage History for the first opportunity
        $firstOppId = $this->db->insertID() - 3; // Rough guess, or we can fetch. simpler to just fetch
        $allOpps = $this->db->table('opportunities')->get()->getResultArray();

        foreach ($allOpps as $opp) {
            $historyData = [
                'opportunity_id' => $opp['id'],
                'stage_name'     => $opp['status'],
                'entered_at'     => date('Y-m-d H:i:s'),
                'changed_by'     => 1, // Assuming admin user ID 1
                'comment'        => 'Initial stage set by seeder'
            ];
            $this->db->table('stage_history')->insert($historyData);
        }
    }
}
