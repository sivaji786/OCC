<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePoolManagementTables extends Migration
{
    public function up()
    {
        // 1. Capital Pools
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'source_type' => [
                'type'       => 'ENUM',
                'constraint' => ['InternalCash', 'ExternalInjection', 'Fund', 'CreditLine', 'Other'],
            ],
            'currency' => [
                'type'       => 'VARCHAR',
                'constraint' => 3,
                'default'    => 'USD',
            ],
            'committed_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'available_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'start_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'end_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Inactive'],
                'default'    => 'Active',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('capital_pools', true);

        // 2. Capital Pool Movements
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'pool_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'movement_date' => [
                'type' => 'DATE',
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Injection', 'Deployment', 'Return', 'Adjustment'],
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'related_capital_request_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pool_id', 'capital_pools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('related_capital_request_id', 'capital_requests', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('capital_pool_movements', true);

        // 3. Investment Mandates
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'pool_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sector_focus' => [
                'type' => 'JSON', // Or TEXT if DB version issues, but CodeIgniter supports JSON in migrations mostly handled as TEXT/JSON
                'null' => true,
            ],
            'min_ticket_size' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'max_ticket_size' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'risk_profile' => [
                'type'       => 'ENUM',
                'constraint' => ['Conservative', 'Balanced', 'Aggressive'],
                'default'    => 'Balanced',
            ],
            'geographic_focus' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'return_target' => [
                'type'       => 'VARCHAR', // e.g., "15% IRR"
                'constraint' => 50,
                'null'       => true,
            ],
            'horizon' => [
                'type'       => 'ENUM',
                'constraint' => ['Short', 'Mid', 'Long'],
                'default'    => 'Mid',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pool_id', 'capital_pools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('investment_mandates', true);

        // 4. Investment Opportunities
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'origin_source' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'stage' => [
                'type'       => 'ENUM',
                'constraint' => ['InitialScreening', 'DueDiligence', 'TermSheet', 'Closing', 'PostInvestment'],
                'default'    => 'InitialScreening',
            ],
            'estimated_investment_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'currency' => [
                'type'       => 'VARCHAR',
                'constraint' => 3,
                'default'    => 'USD',
            ],
            'related_project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'related_external_deal_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'risk_rating' => [
                'type'       => 'INT',
                'constraint' => 3,
                'null'       => true,
            ],
            'fit_with_mandate_score' => [
                'type'       => 'INT',
                'constraint' => 3,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('investment_opportunities', true);

        // 5. Opportunity Stage History (Investment specific)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'investment_opportunity_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'stage_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'entered_at' => [
                'type' => 'DATETIME',
            ],
            'exited_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_opportunity_id', 'investment_opportunities', 'id', 'CASCADE', 'CASCADE', 'fk_inv_opp_stage_hist_inv_opp_id');
        $this->forge->createTable('investment_opportunity_stage_history', true);

        // 6. Deployment Plans
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'investment_opportunity_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'capital_pool_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'planned_deployment_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'planned_deployment_date' => [
                'type' => 'DATE',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Planned', 'Approved', 'Deployed', 'Cancelled'],
                'default'    => 'Planned',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        // $this->forge->addForeignKey('investment_opportunity_id', 'investment_opportunities', 'id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('capital_pool_id', 'capital_pools', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('deployment_plans', true);
    }

    public function down()
    {
        $this->forge->dropTable('deployment_plans');
        $this->forge->dropTable('investment_opportunity_stage_history');
        $this->forge->dropTable('investment_opportunities');
        $this->forge->dropTable('investment_mandates');
        $this->forge->dropTable('capital_pool_movements');
        $this->forge->dropTable('capital_pools');
    }
}
