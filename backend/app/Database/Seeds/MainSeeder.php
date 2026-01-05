<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // Clear tables to avoid duplicates
        $this->db->table('investment_documents')->where('id >', 0)->delete();
        $this->db->table('investment_initiatives')->where('id >', 0)->delete();
        $this->db->table('opportunities')->where('id >', 0)->delete();
        $this->db->table('projects')->where('id >', 0)->delete();
        $this->db->table('users')->where('id >', 0)->delete();
        $this->db->table('roles')->where('id >', 0)->delete();
        $this->db->table('business_units')->where('id >', 0)->delete();
        $this->db->table('project_types')->where('id >', 0)->delete();
        $this->db->table('sectors')->where('id >', 0)->delete();
        $this->db->table('risk_categories')->where('id >', 0)->delete();
        $this->db->table('currencies')->where('id >', 0)->delete();

        // Roles
        $roles = [
            ['name' => 'Admin', 'description' => 'System Administrator'],
            ['name' => 'PMO', 'description' => 'Project Management Office'],
            ['name' => 'Project Manager', 'description' => 'Project Manager'],
            ['name' => 'Investment Manager', 'description' => 'Investment Manager'],
            ['name' => 'Analyst', 'description' => 'Business Analyst'],
            ['name' => 'Viewer', 'description' => 'Read-only access'],
        ];
        $this->db->table('roles')->insertBatch($roles);

        // Admin User
        $adminRole = $this->db->table('roles')->where('name', 'Admin')->get()->getRow();
        $this->db->table('users')->insert([
            'role_id'    => $adminRole->id,
            'first_name' => 'System',
            'last_name'  => 'Admin',
            'email'      => 'admin@example.com',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $adminId = $this->db->insertID();

        // Business Units
        $bus = [['name' => 'Technology'], ['name' => 'Finance'], ['name' => 'Operations'], ['name' => 'Marketing']];
        $this->db->table('business_units')->insertBatch($bus);

        // Project Types
        $pts = [['name' => 'Internal'], ['name' => 'Client Project'], ['name' => 'R&D'], ['name' => 'Infrastructure']];
        $this->db->table('project_types')->insertBatch($pts);

        // Sectors
        $sectors = [['name' => 'FinTech'], ['name' => 'HealthTech'], ['name' => 'Logistics'], ['name' => 'Energy']];
        $this->db->table('sectors')->insertBatch($sectors);

        // Risk Categories
        $rcs = [['name' => 'Financial'], ['name' => 'Operational'], ['name' => 'Technical'], ['name' => 'Legal']];
        $this->db->table('risk_categories')->insertBatch($rcs);

        // Currencies
        $currencies = [
            ['code' => 'USD', 'symbol' => '$'],
            ['code' => 'EUR', 'symbol' => '€'],
            ['code' => 'GBP', 'symbol' => '£'],
            ['code' => 'SAR', 'symbol' => 'SR'],
        ];
        $this->db->table('currencies')->insertBatch($currencies);

        // Projects
        $techBU = $this->db->table('business_units')->where('name', 'Technology')->get()->getRow();
        $opsBU = $this->db->table('business_units')->where('name', 'Operations')->get()->getRow();
        $clientPT = $this->db->table('project_types')->where('name', 'Client Project')->get()->getRow();
        $infraPT = $this->db->table('project_types')->where('name', 'Infrastructure')->get()->getRow();
        $logisticsSector = $this->db->table('sectors')->where('name', 'Logistics')->get()->getRow();
        $usd = $this->db->table('currencies')->where('code', 'USD')->get()->getRow();

        $projects = [
            [
                'code' => 'PRJ-2024-001',
                'name' => 'Strategic Expansion Alpha',
                'description' => 'Optimizing supply chain operations across EMEA.',
                'sponsor' => 'Sarah Connor',
                'business_unit_id' => $opsBU->id,
                'project_type_id' => $clientPT->id,
                'sector_id' => $logisticsSector->id,
                'priority' => 'High',
                'start_date' => '2024-01-10',
                'end_date' => '2024-11-15',
                'baseline_budget' => 450000,
                'current_budget' => 437500,
                'currency_id' => $usd->id,
                'status' => 'In Progress',
                'percent_complete' => 65,
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'code' => 'PRJ-2024-002',
                'name' => 'Cloud Migration Phase 2',
                'description' => 'Migrating legacy systems to AWS.',
                'sponsor' => 'James Wilson',
                'business_unit_id' => $techBU->id,
                'project_type_id' => $infraPT->id,
                'sector_id' => $logisticsSector->id,
                'priority' => 'Medium',
                'start_date' => '2024-02-15',
                'end_date' => '2024-08-20',
                'baseline_budget' => 1200000,
                'current_budget' => 1200000,
                'currency_id' => $usd->id,
                'status' => 'In Progress',
                'percent_complete' => 40,
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('projects')->insertBatch($projects);

        // Opportunities (Pipeline)
        $opportunities = [
            [
                'name' => 'Cloud Infrastructure Upgrade',
                'client_name' => 'Alpha Corp',
                'segment' => 'Enterprise',
                'origin_source' => 'Referral',
                'estimated_value' => 850000,
                'currency_id' => $usd->id,
                'expected_start_date' => '2024-06-01',
                'owner_id' => $adminId,
                'current_stage' => 'Prospect',
                'base_win_probability' => 20,
            ],
            [
                'name' => 'Data Center Migration',
                'client_name' => 'Global Tech',
                'segment' => 'Mid-Market',
                'origin_source' => 'Inbound',
                'estimated_value' => 1200000,
                'currency_id' => $usd->id,
                'expected_start_date' => '2024-07-15',
                'owner_id' => $adminId,
                'current_stage' => 'Qualified',
                'base_win_probability' => 45,
            ]
        ];
        $this->db->table('opportunities')->insertBatch($opportunities);

        // Investments
        $investments = [
            [
                'name' => 'Solar Farm JV - Jordan',
                'description' => 'Large scale solar energy production.',
                'asset_name_or_project' => 'Solar Alpha',
                'sponsor_id' => $adminId,
                'type' => 'JV',
                'sector_id' => $this->db->table('sectors')->where('name', 'Energy')->get()->getRow()->id,
                'geography' => 'Jordan',
                'currency_id' => $usd->id,
                'status' => 'Invested',
            ]
        ];
        $this->db->table('investment_initiatives')->insertBatch($investments);
    }
}
