<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePlanningTables extends Migration
{
    public function up()
    {
        // 1. Budgets
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'fiscal_year' => [
                'type'       => 'INT',
                'constraint' => 4,
            ],
            'version_name' => [ // e.g. "Original", "Revised 1"
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'default'    => 'Original',
            ],
            'level' => [
                'type'       => 'ENUM',
                'constraint' => ['Company', 'BusinessUnit', 'Project', 'CostCenter'],
                'default'    => 'Company',
            ],
            'reference_id' => [ // project_id or cost_center_id
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Draft', 'Submitted', 'Approved', 'Locked'],
                'default'    => 'Draft',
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
        $this->forge->createTable('budgets');

        // 2. Budget Lines
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'budget_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'period' => [ // YYYY-MM
                'type'       => 'VARCHAR',
                'constraint' => '7',
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('budget_id', 'budgets', 'id', 'CASCADE', 'CASCADE', 'fk_bline_budget');
        $this->forge->addForeignKey('account_id', 'chart_of_accounts', 'id', 'RESTRICT', 'CASCADE', 'fk_bline_account');
        $this->forge->createTable('budget_lines');

        // 3. Forecasts
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Rolling', 'Scenario'],
                'default'    => 'Rolling',
            ],
            'horizon' => [
                'type'       => 'ENUM',
                'constraint' => ['Monthly', 'Quarterly'],
                'default'    => 'Monthly',
            ],
            'start_period' => [
                'type'       => 'VARCHAR',
                'constraint' => '7',
            ],
            'end_period' => [
                'type'       => 'VARCHAR',
                'constraint' => '7',
            ],
            'base_budget_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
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
        $this->forge->addForeignKey('base_budget_id', 'budgets', 'id', 'SET NULL', 'CASCADE', 'fk_forecast_budget');
        $this->forge->createTable('forecasts');

        // 4. Forecast Lines
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'forecast_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'period' => [
                'type'       => 'VARCHAR',
                'constraint' => '7',
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'scenario_label' => [
                'type'       => 'VARCHAR',
                'constraint' => '50', // Base, Optimistic, Pessimistic
                'default'    => 'Base',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('forecast_id', 'forecasts', 'id', 'CASCADE', 'CASCADE', 'fk_fline_forecast');
        $this->forge->addForeignKey('account_id', 'chart_of_accounts', 'id', 'RESTRICT', 'CASCADE', 'fk_fline_account');
        $this->forge->createTable('forecast_lines');
    }

    public function down()
    {
        $this->forge->dropTable('forecast_lines');
        $this->forge->dropTable('forecasts');
        $this->forge->dropTable('budget_lines');
        $this->forge->dropTable('budgets');
    }
}
