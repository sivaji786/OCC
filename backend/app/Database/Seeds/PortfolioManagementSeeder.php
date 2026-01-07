<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PortfolioManagementSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Portfolios
        $portfolios = [
            [
                'name' => 'North America Growth Fund',
                'description' => 'Focused on high-growth NA tech stocks.',
                'strategy' => 'Aggressive Growth',
                'base_currency' => 'USD',
                'manager_id' => 1,
                'status' => 'Active'
            ],
            [
                'name' => 'Global Balanced Income',
                'description' => 'Dividend yielding assets worldwide.',
                'strategy' => 'Income',
                'base_currency' => 'USD',
                'manager_id' => 1,
                'status' => 'Active'
            ]
        ];

        foreach ($portfolios as $p) {
            $existing = $db->table('investment_portfolios')->where('name', $p['name'])->get()->getRow();
            if ($existing) {
                $portfolioId = $existing->id;
            } else {
                $db->table('investment_portfolios')->insert($p);
                $portfolioId = $db->insertID();
            }

            // 2. Portfolio Assets
            $assets = [];
            if ($p['strategy'] === 'Aggressive Growth') {
                $assets = [
                    ['name' => 'TechGiant Corp', 'asset_type' => 'Equity', 'quantity' => 1000, 'acquisition_price' => 150000.00, 'current_value' => 180000.00],
                    ['name' => 'AI Startups ETF', 'asset_type' => 'Fund', 'quantity' => 500, 'acquisition_price' => 50000.00, 'current_value' => 55000.00],
                ];
            } else {
                $assets = [
                    ['name' => 'US Treasury Bonds', 'asset_type' => 'Bond', 'quantity' => 100, 'acquisition_price' => 100000.00, 'current_value' => 102000.00],
                    ['name' => 'BlueChip Div King', 'asset_type' => 'Equity', 'quantity' => 2000, 'acquisition_price' => 80000.00, 'current_value' => 82000.00],
                ];
            }

            foreach ($assets as $asset) {
                $asset['portfolio_id'] = $portfolioId;
                $asset['acquisition_date'] = date('Y-m-d', strtotime('-1 year'));
                
                // Existence check for duplicate assets
                $existingAsset = $db->table('portfolio_assets')->where(['portfolio_id' => $portfolioId, 'name' => $asset['name']])->get()->getRow();
                if (!$existingAsset) {
                    $db->table('portfolio_assets')->insert($asset);
                }
            }

            // 3. Risk Exposure (Mock)
            // Check existence
            $existingRisk = $db->table('asset_risk_exposures')->where(['portfolio_id' => $portfolioId, 'risk_category' => 'Market Risk'])->get()->getRow();
            if (!$existingRisk) {
                $db->table('asset_risk_exposures')->insert([
                    'portfolio_id' => $portfolioId,
                    'risk_category' => 'Market Risk',
                    'exposure_amount' => 150000.00, // Mock
                    'exposure_percentage' => 15.5, // risk_percentage -> exposure_percentage
                    'mitigation_strategy' => 'Sector Diversification',
                    // 'reported_date' => date('Y-m-d') // Column doesn't exist
                    'created_at' => date('Y-m-d H:i:s'), 
                ]);
            }
        }
    }
}
