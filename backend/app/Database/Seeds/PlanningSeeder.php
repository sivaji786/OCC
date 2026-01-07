<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PlanningSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        
        // Ensure we have some accounts first
        $accounts = $db->table('chart_of_accounts')->get()->getResultArray();
        if (empty($accounts)) {
            echo "No Chart of Accounts found. Please run FinancialSeeder first.\n";
            return;
        }

        // 1. Create a Base Budget for 2026
        $db->table('budgets')->insert([
            'fiscal_year' => 2026,
            'version_name' => 'Original Board Approved',
            'level' => 'Company',
            'created_by' => 1,
            'status' => 'Approved',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $budgetId = $db->insertID();

        // Seed Budget Lines
        $budgetLines = [];
        foreach(array_slice($accounts, 0, 5) as $acc) {
            $budgetLines[] = [
                'budget_id' => $budgetId,
                'account_id' => $acc['id'],
                'period' => '2026-01',
                'amount' => 1000.00
            ];
            $budgetLines[] = [
                'budget_id' => $budgetId,
                'account_id' => $acc['id'],
                'period' => '2026-02',
                'amount' => 1200.00
            ];
        }
        $db->table('budget_lines')->insertBatch($budgetLines);
        echo "Created Budget ID: $budgetId with " . count($budgetLines) . " lines.\n";

        // 2. Create a Rolling Forecast
        $db->table('forecasts')->insert([
            'name' => 'Q1 Rolling Forecast',
            'type' => 'Rolling',
            'horizon' => 'Monthly',
            'start_period' => '2026-01',
            'end_period' => '2026-12',
            'base_budget_id' => $budgetId,
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $rollingId = $db->insertID();
        
        // Seed Rolling Forecast Lines
        $rollingLines = [];
        foreach(array_slice($accounts, 0, 3) as $acc) {
            $rollingLines[] = [
                'forecast_id' => $rollingId,
                'account_id' => $acc['id'],
                'period' => '2026-03',
                'amount' => 1500.00,
                'scenario_label' => 'Base'
            ];
        }
        $db->table('forecast_lines')->insertBatch($rollingLines);
        echo "Created Rolling Forecast ID: $rollingId\n";

        // 3. Create Scenario Planning
        $db->table('forecasts')->insert([
            'name' => 'Market Expansion Scenarios',
            'type' => 'Scenario',
            'horizon' => 'Monthly',
            'start_period' => '2026-06',
            'end_period' => '2026-12',
            'created_by' => 1,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        $scenarioId = $db->insertID();

        // Seed Scenario Lines
        $scenarioLines = [];
        foreach(array_slice($accounts, 0, 2) as $acc) {
            // Base Case
            $scenarioLines[] = ['forecast_id' => $scenarioId, 'account_id' => $acc['id'], 'period' => '2026-06', 'amount' => 5000.00, 'scenario_label' => 'Base'];
            // Optimistic
            $scenarioLines[] = ['forecast_id' => $scenarioId, 'account_id' => $acc['id'], 'period' => '2026-06', 'amount' => 7500.00, 'scenario_label' => 'Optimistic'];
            // Pessimistic
            $scenarioLines[] = ['forecast_id' => $scenarioId, 'account_id' => $acc['id'], 'period' => '2026-06', 'amount' => 3000.00, 'scenario_label' => 'Pessimistic'];
        }
        $db->table('forecast_lines')->insertBatch($scenarioLines);
        echo "Created Scenario Forecast ID: $scenarioId\n";
    }
}
