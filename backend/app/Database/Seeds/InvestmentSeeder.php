<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InvestmentSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 0. Ensure Sectors and Currencies exist & Get Valid IDs
        $sectorId = $this->getValidSectorId($db);
        $currencyId = $this->getValidCurrencyId($db);
        $userId = $this->getValidUserId($db);

        // 1. Create Investment Initiatives
        $investments = [
            [
                'name' => 'Project Alpha Expansion',
                'description' => 'Strategic expansion of Alpha plant.',
                'asset_name_or_project' => 'Alpha Plant',
                'sponsor_id' => $userId,
                'type' => 'equity',
                'sector_id' => $sectorId, 
                'geography' => 'North America',
                'currency_id' => $currencyId,
                'status' => 'Under DD',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'TechStart Ventures Series B',
                'description' => 'Investment in AI startup.',
                'asset_name_or_project' => 'TechStart Inc.',
                'sponsor_id' => $userId,
                'type' => 'venture',
                'sector_id' => $sectorId,
                'geography' => 'Europe',
                'currency_id' => $currencyId,
                'status' => 'Screening',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Green Energy Solar Farm',
                'description' => '50MW solar farm.',
                'asset_name_or_project' => 'Nevada Solar 1',
                'sponsor_id' => $userId,
                'type' => 'infrastructure',
                'sector_id' => $sectorId,
                'geography' => 'North America',
                'currency_id' => $currencyId,
                'status' => 'Invested',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];

        $builder = $db->table('investment_initiatives');
        
        foreach ($investments as $inv) {
            $existing = $builder->where('name', $inv['name'])->get()->getRow();
            if (!$existing) {
                $builder->insert($inv);
                $invId = $db->insertID();
            } else {
                $invId = $existing->id;
            }

            $this->seedDocuments($db, $invId, $userId);
            $this->seedDueDiligence($db, $invId, $userId);
            $this->seedFinancials($db, $invId);
            $this->seedExitStrategy($db, $invId);
        }
    }

    private function getValidUserId($db) {
        $user = $db->table('users')->select('id')->limit(1)->get()->getRow();
        if ($user) return $user->id;
        
        $user_data = [
            'role_id' => 1,
            'first_name' => 'Seed',
            'last_name' => 'User',
            'email' => 'seed@example.com',
            'password' => password_hash('password', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $db->table('users')->insert($user_data);
        return $db->insertID();
    }

    private function getValidSectorId($db) {
        $sector = $db->table('sectors')->select('id')->limit(1)->get()->getRow();
        if ($sector) return $sector->id;

        $db->table('sectors')->insert(['name' => 'Manufacturing']);
        return $db->insertID();
    }

    private function getValidCurrencyId($db) {
        $currency = $db->table('currencies')->select('id')->limit(1)->get()->getRow();
        if ($currency) return $currency->id;

        $db->table('currencies')->insert(['code' => 'USD', 'symbol' => '$']);
        return $db->insertID();
    }

    private function seedDocuments($db, $invId, $userId)
    {
        // Schema: investment_id, category, title, file_path, version_number, uploaded_by, uploaded_at, is_final_approved, approved_by, approved_at
        $docs = [
            [
                'investment_id' => $invId,
                'category' => 'IM',
                'title' => 'Investment Memo Draft',
                'file_path' => '/uploads/investments/dummy_im.pdf',
                'version_number' => '1.0',
                'uploaded_by' => $userId,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'is_final_approved' => 0
            ],
            [
                'investment_id' => $invId,
                'category' => 'Legal',
                'title' => 'Signed NDA',
                'file_path' => '/uploads/investments/dummy_nda.pdf',
                'version_number' => '1.0',
                'uploaded_by' => $userId,
                'uploaded_at' => date('Y-m-d H:i:s', strtotime('-5 days')),
                'is_final_approved' => 1
            ],
             [
                'investment_id' => $invId,
                'category' => 'Financial',
                'title' => 'Financial Model v3',
                'file_path' => '/uploads/investments/dummy_model.xlsx',
                'version_number' => '3.0',
                'uploaded_by' => $userId,
                'uploaded_at' => date('Y-m-d H:i:s', strtotime('-2 days')),
                'is_final_approved' => 0
            ]
        ];
        
        $builder = $db->table('investment_documents');
        foreach($docs as $doc) {
            $exists = $builder->where('investment_id', $invId)->where('title', $doc['title'])->countAllResults();
            if ($exists == 0) {
                 $builder->insert($doc);
            }
        }
    }

    private function seedDueDiligence($db, $invId, $userId)
    {
        // Schema: investment_id, type, title, description, assigned_to, due_date, status, findings, recommendation
        // assigned_to is likely a user ID? The schema says int(11) usually or varchar? 
        // Based on `assigned_to` in typical OOC schemas it might be user ID. I'll use userId.
        
        $items = [
            ['type' => 'Legal', 'title' => 'Incorporation Check', 'description' => 'Verify articles of incorporation', 'status' => 'Completed', 'assigned_to' => $userId],
            ['type' => 'Financial', 'title' => 'Historical Audit', 'description' => '3 year audit review', 'status' => 'Completed', 'assigned_to' => $userId],
            ['type' => 'Technical', 'title' => 'Code Audit', 'description' => 'Review GitHub repos', 'status' => 'Pending', 'assigned_to' => $userId],
        ];

        $builder = $db->table('due_diligence_items');
        foreach ($items as $item) {
            $item['investment_id'] = $invId;
            $item['due_date'] = date('Y-m-d', strtotime('+2 weeks'));
            $item['findings'] = 'Initial findings pending.';
            $item['recommendation'] = 'Proceed with caution.';
            
            $exists = $builder->where('investment_id', $invId)->where('title', $item['title'])->countAllResults();
            if ($exists == 0) {
                $builder->insert($item);
            }
        }
    }

    private function seedFinancials($db, $invId)
    {
        // Schema: investment_id, period_start_date, period_end_date, revenue, cost, ebitda, net_profit, cash_flow
        $kpis = [
            ['period_start_date' => '2023-01-01', 'period_end_date' => '2023-12-31', 'revenue' => 5000000.00, 'cost' => 3000000.00, 'ebitda' => 2000000.00, 'net_profit' => 1500000.00, 'cash_flow' => 1200000.00],
            ['period_start_date' => '2024-01-01', 'period_end_date' => '2024-12-31', 'revenue' => 6000000.00, 'cost' => 3500000.00, 'ebitda' => 2500000.00, 'net_profit' => 1900000.00, 'cash_flow' => 1600000.00],
        ];
        $builderKPI = $db->table('financial_kpi_records');
        foreach ($kpis as $kpi) {
            $kpi['investment_id'] = $invId;
            $exists = $builderKPI->where('investment_id', $invId)->where('period_start_date', $kpi['period_start_date'])->countAllResults();
            if ($exists == 0) {
                $builderKPI->insert($kpi);
            }
        }

        // Schema: investment_id, name, assumptions, projected_ebitda, projected_net_profit, projected_cash_flows
        $scenarios = [
            [
                'name' => 'Base Case', 
                'assumptions' => json_encode(['growth' => '5%', 'inflation' => '2%']), 
                'projected_ebitda' => json_encode(['2025' => 2500000, '2026' => 2750000]), 
                'projected_net_profit' => json_encode(['2025' => 1800000, '2026' => 1980000]), 
                'projected_cash_flows' => json_encode(['2025' => 1500000, '2026' => 1650000])
            ],
            [
                'name' => 'Optimistic', 
                'assumptions' => json_encode(['growth' => '10%', 'inflation' => '2%']), 
                'projected_ebitda' => json_encode(['2025' => 3500000, '2026' => 4000000]), 
                'projected_net_profit' => json_encode(['2025' => 2800000, '2026' => 3200000]), 
                'projected_cash_flows' => json_encode(['2025' => 2500000, '2026' => 2900000])
            ],
        ];
        $builderScenario = $db->table('financial_scenarios');
        foreach ($scenarios as $scen) {
            $scen['investment_id'] = $invId;
            $exists = $builderScenario->where('investment_id', $invId)->where('name', $scen['name'])->countAllResults();
            if ($exists == 0) {
                $builderScenario->insert($scen);
            }
        }
    }

    private function seedExitStrategy($db, $invId)
    {
        // Schema: investment_id, exit_type, planned_exit_date, target_irr, valuation_assumptions, status
        $data = [
            'investment_id' => $invId,
            'exit_type' => 'trade_sale',
            'planned_exit_date' => date('Y-m-d', strtotime('+3 years')),
            'target_irr' => 22.50,
            'valuation_assumptions' => json_encode(['multiple' => '10x EBITDA']),
            'status' => 'Planned'
        ];
        
        $builder = $db->table('exit_strategies');
        $exists = $builder->where('investment_id', $invId)->countAllResults();
        if ($exists == 0) {
             $builder->insert($data);
        }
    }
}
