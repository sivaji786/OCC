<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        // Ensure dependencies exist
        $techBU = $this->db->table('business_units')->where('code', 'TECH')->get()->getRow();
        if (!$techBU) $techBU = $this->db->table('business_units')->where('name', 'Technology')->get()->getRow(); // Fallback

        $opsBU = $this->db->table('business_units')->where('code', 'OPS')->get()->getRow();
        if (!$opsBU) $opsBU = $this->db->table('business_units')->where('name', 'Operations')->get()->getRow();

        // If BUs missing, run MasterDataSeeder first? Or just skip/error. We assume MainSeeder runs MasterData first.
        if (!$techBU || !$opsBU) {
             // Try to fetch *any* BU if specific ones fail, to avoid crash
             $techBU = $this->db->table('business_units')->get()->getRow();
             $opsBU = $techBU;
        }

        $projectTypes = $this->db->table('project_types')->get()->getResultArray();
        $clientPT = null;
        $infraPT = null;
        foreach($projectTypes as $pt) {
            if (stripos($pt['name'], 'client') !== false) $clientPT = (object)$pt;
            if (stripos($pt['name'], 'infra') !== false) $infraPT = (object)$pt;
        }
        // Fallbacks
        if (!$clientPT && !empty($projectTypes)) $clientPT = (object)$projectTypes[0];
        if (!$infraPT && !empty($projectTypes)) $infraPT = (object)$projectTypes[count($projectTypes)-1];

        // Sectors (if table exists and populated)
        $logisticsSector = null;
        if ($this->db->tableExists('sectors')) {
            $logisticsSector = $this->db->table('sectors')->where('name', 'Logistics')->get()->getRow();
            if (!$logisticsSector) {
                // Insert if missing provided sectors table exists
                 $this->db->table('sectors')->insert(['name' => 'Logistics']);
                 $logisticsSector = $this->db->table('sectors')->where('name', 'Logistics')->get()->getRow();
            }
        }
        
        $usd = null;
        if ($this->db->tableExists('currencies')) {
             $usd = $this->db->table('currencies')->where('code', 'USD')->get()->getRow();
             if (!$usd) {
                 $this->db->table('currencies')->insert(['code' => 'USD', 'symbol' => '$']);
                 $usd = $this->db->table('currencies')->where('code', 'USD')->get()->getRow();
             }
        }

        // Projects Data
        $projects = [
            [
                'code' => 'PRJ-2024-001',
                'name' => 'Strategic Expansion Alpha',
                'description' => 'Optimizing supply chain operations across EMEA.',
                'sponsor' => 'Sarah Connor',
                'business_unit_id' => $opsBU->id ?? 1,
                'project_type_id' => $clientPT->id ?? 1,
                'sector_id' => $logisticsSector->id ?? 1,
                'priority' => 'High',
                'start_date' => '2024-01-10',
                'end_date' => '2024-11-15',
                'baseline_budget' => 450000,
                'current_budget' => 437500,
                'currency_id' => $usd->id ?? 1,
                'status' => 'In Progress',
                'percent_complete' => 65,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'code' => 'PRJ-2024-002',
                'name' => 'Cloud Migration Phase 2',
                'description' => 'Migrating legacy systems to AWS.',
                'sponsor' => 'James Wilson',
                'business_unit_id' => $techBU->id ?? 1,
                'project_type_id' => $infraPT->id ?? 1,
                'sector_id' => $logisticsSector->id ?? 1,
                'priority' => 'Medium',
                'start_date' => '2024-02-15',
                'end_date' => '2024-08-20',
                'baseline_budget' => 1200000,
                'current_budget' => 1200000,
                'currency_id' => $usd->id ?? 1,
                'status' => 'In Progress',
                'percent_complete' => 40,
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        foreach ($projects as $project) {
            if ($this->db->table('projects')->where('code', $project['code'])->countAllResults() == 0) {
                $this->db->table('projects')->insert($project);
            }
        }
    }
}
