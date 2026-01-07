<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFMSTables extends Migration
{
    public function up()
    {
        // 1. Chart of Accounts
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'description' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Asset', 'Liability', 'Equity', 'Revenue', 'Expense'],
            ],
            'parent_account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'is_posting' => [
                'type'       => 'BOOLEAN',
                'default'    => true,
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
        $this->forge->addForeignKey('parent_account_id', 'chart_of_accounts', 'id', 'SET NULL', 'CASCADE', 'fk_coa_parent');
        $this->forge->createTable('chart_of_accounts');

        // 2. Journals
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'journal_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'date' => [
                'type' => 'DATE',
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'reference' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'source_module' => [
                'type'       => 'ENUM',
                'constraint' => ['FMS', 'Revenue', 'Cost', 'Projects', 'Investments'],
                'default'    => 'FMS',
            ],
            'reference_id' => [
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
            'approved_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'approved_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Draft', 'Posted', 'Reversed'],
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
        // Assuming 'users' table exists from Auth module
        //$this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'CASCADE', 'fk_journal_created_by'); 
        $this->forge->createTable('journals');

        // 3. Journal Lines
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'journal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'debit_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'credit_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'cost_center_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'vendor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'customer_id' => [  // Simplified: linking to users or separate customer table? Assuming separate or user.
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('journal_id', 'journals', 'id', 'CASCADE', 'CASCADE', 'fk_jline_journal');
        $this->forge->addForeignKey('account_id', 'chart_of_accounts', 'id', 'RESTRICT', 'CASCADE', 'fk_jline_account');
        // Optional: FKs to project_id, etc. if tables guaranteed to exist. created via 2026-01-05-170333_CreateProjectModuleTables.php
        // $this->forge->addForeignKey('project_id', 'projects', 'id', 'SET NULL', 'CASCADE', 'fk_jline_project');
        $this->forge->createTable('journal_lines');

        // 4. Inter-Company Transactions
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'from_entity_id' => [ // Assuming multi-tenant or multi-entity setup, storing ID for now
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'to_entity_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'journal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'currency' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'default'    => 'USD',
            ],
            'transaction_date' => [
                'type' => 'DATE',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Draft', 'Posted', 'Settled'],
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
        $this->forge->addForeignKey('journal_id', 'journals', 'id', 'SET NULL', 'CASCADE', 'fk_interco_journal');
        $this->forge->createTable('inter_company_transactions');
    }

    public function down()
    {
        $this->forge->dropTable('inter_company_transactions');
        $this->forge->dropTable('journal_lines');
        $this->forge->dropTable('journals');
        $this->forge->dropTable('chart_of_accounts');
    }
}
