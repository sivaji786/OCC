<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 0. Cleanup (Reverse Order of Dependencies)
        $this->db->disableForeignKeyChecks();
        
        // Phase 2 Cleanup
        $this->db->table('procurement_requests')->truncate();
        $this->db->table('overhead_allocations')->truncate();
        $this->db->table('expense_approval_workflow')->truncate();
        $this->db->table('expenses')->truncate();
        $this->db->table('cost_center_assignments')->truncate();
        $this->db->table('cost_centers')->truncate();
        // $this->db->table('invoice_items')->truncate(); // If exists
        $this->db->table('invoices')->truncate();
        $this->db->table('contracts')->truncate();
        $this->db->table('cash_movements')->truncate();
        $this->db->table('bank_accounts')->truncate();
        $this->db->table('forecast_lines')->truncate();
        $this->db->table('forecasts')->truncate();
        $this->db->table('budget_lines')->truncate();
        $this->db->table('budgets')->truncate();
        $this->db->table('journal_lines')->truncate();
        $this->db->table('journals')->truncate();
        $this->db->table('chart_of_accounts')->truncate(); // COA

        // Phase 1 Cleanup
        $this->db->table('project_resource_assignments')->truncate();
        $this->db->table('project_suppliers')->truncate(); // Correct table name? Check migration.
        $this->db->table('project_risks')->truncate();
        $this->db->table('project_milestones')->truncate();
        $this->db->table('projects')->truncate();
        
        $this->db->table('stage_history')->truncate();
        $this->db->table('opportunity_criteria_scores')->truncate(); // If exists
        $this->db->table('opportunity_scores')->truncate(); // If exists
        $this->db->table('scoring_criteria')->truncate();
        $this->db->table('scoring_models')->truncate();
        $this->db->table('opportunities')->truncate();
        
        // $this->db->table('investment_financial_scenarios')->truncate(); // Check names
        // $this->db->table('investment_financial_records')->truncate();
        $this->db->table('investment_documents')->truncate();
        $this->db->table('investment_initiatives')->truncate();
        
        $this->db->table('resource_skills')->truncate();
        $this->db->table('resources')->truncate();
        
        $this->db->table('users')->truncate();
        $this->db->table('roles')->truncate();
        
        $this->db->table('locations')->truncate();
        $this->db->table('departments')->truncate();
        $this->db->table('skills')->truncate();
        $this->db->table('project_types')->truncate();
        $this->db->table('business_units')->truncate();
        $this->db->table('sectors')->truncate();
        $this->db->table('risk_categories')->truncate();
        $this->db->table('currencies')->truncate();

        $this->db->enableForeignKeyChecks();

        // 1. Master Data (Foundation)
        $this->call('MasterDataSeeder');

        // 2. Auth (Users & Roles)
        $this->call('AuthSeeder');

        // 3. Resources (People)
        $this->call('ResourceSeeder');

        // 4. Projects (Core Entity)
        $this->call('ProjectSeeder');

        // 5. Project Details (Milestones, Risks, etc.)
        $this->call('ProjectDetailSeeder');

        // 6. Pipeline (Opportunities)
        $this->call('PipelineSeeder');

        // 7. Investments
        $this->call('InvestmentSeeder');

        // 8. Phase 2: Financials
        $this->call('FinancialSeeder'); // FMS, Treasury
        $this->call('CostControlSeeder'); // Cost
        
        // 9. Asset & Capital Management
        $this->call('AssetControlSeeder');
        $this->call('CapitalManagementSeeder');
        
        // 10. P1 Transactional Data
        $this->call('P1FeaturesSeeder');


        
        // Note: Check if Revenue specifics are in FinancialSeeder or need separate
        // Assuming FinancialSeeder covers basic revenue/contracts or we add RevenueSeeder if needed.
    }
}
