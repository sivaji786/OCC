<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInvestmentModuleTables extends Migration
{
    public function up()
    {
        // Investment Initiatives
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'                   => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'            => ['type' => 'TEXT', 'null' => true],
            'asset_name_or_project'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'sponsor_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'type'                   => ['type' => 'ENUM', 'constraint' => ['equity', 'debt', 'JV', 'strategic'], 'default' => 'equity'],
            'sector_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'geography'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'currency_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'                 => ['type' => 'ENUM', 'constraint' => ['Screening', 'Under DD', 'Approved', 'Invested', 'Exited', 'Dropped'], 'default' => 'Screening'],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('sponsor_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('sector_id', 'sectors', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('currency_id', 'currencies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('investment_initiatives');

        // Investment Documents
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'investment_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'category'          => ['type' => 'ENUM', 'constraint' => ['term_sheet', 'IM', 'legal_doc', 'board_approval', 'contract', 'other'], 'default' => 'other'],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'         => ['type' => 'VARCHAR', 'constraint' => 500],
            'version_number'    => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'uploaded_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'uploaded_at'       => ['type' => 'DATETIME', 'null' => true],
            'is_final_approved' => ['type' => 'BOOLEAN', 'default' => false],
            'approved_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_id', 'investment_initiatives', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('investment_documents');

        // Due Diligence Items
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'investment_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type'           => ['type' => 'ENUM', 'constraint' => ['legal', 'financial', 'technical', 'commercial', 'operational'], 'default' => 'legal'],
            'title'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'    => ['type' => 'TEXT', 'null' => true],
            'assigned_to'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'due_date'       => ['type' => 'DATE', 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Not Started', 'In Progress', 'Done', 'Blocked'], 'default' => 'Not Started'],
            'findings'       => ['type' => 'TEXT', 'null' => true],
            'recommendation' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_id', 'investment_initiatives', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('due_diligence_items');

        // Financial KPI Records
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'investment_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'period_start_date' => ['type' => 'DATE'],
            'period_end_date'   => ['type' => 'DATE'],
            'revenue'           => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'cost'              => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'ebitda'            => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'net_profit'        => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'cash_flow'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_id', 'investment_initiatives', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('financial_kpi_records');

        // Financial Scenarios
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'investment_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 100],
            'assumptions'          => ['type' => 'JSON', 'null' => true],
            'projected_ebitda'     => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'projected_net_profit' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'projected_cash_flows' => ['type' => 'JSON', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_id', 'investment_initiatives', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('financial_scenarios');

        // Exit Strategies
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'investment_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'exit_type'             => ['type' => 'ENUM', 'constraint' => ['trade_sale', 'ipo', 'buyback', 'secondary', 'other'], 'default' => 'trade_sale'],
            'planned_exit_date'     => ['type' => 'DATE', 'null' => true],
            'target_irr'            => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'valuation_assumptions' => ['type' => 'JSON', 'null' => true],
            'status'                => ['type' => 'ENUM', 'constraint' => ['Planned', 'Under Preparation', 'Marketing', 'Executed', 'Dropped'], 'default' => 'Planned'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('investment_id', 'investment_initiatives', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('exit_strategies');
    }

    public function down()
    {
        $this->forge->dropTable('exit_strategies');
        $this->forge->dropTable('financial_scenarios');
        $this->forge->dropTable('financial_kpi_records');
        $this->forge->dropTable('due_diligence_items');
        $this->forge->dropTable('investment_documents');
        $this->forge->dropTable('investment_initiatives');
    }
}
