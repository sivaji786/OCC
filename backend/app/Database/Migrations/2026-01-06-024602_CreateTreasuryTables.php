<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTreasuryTables extends Migration
{
    public function up()
    {
        // 1. Bank Accounts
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
            'bank_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'account_number' => [
                'type'       => 'VARCHAR',
                'constraint' => '50', // Mask in UI, store encrypted ideally, but plain for now
            ],
            'currency' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'default'    => 'USD',
            ],
            'opening_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'current_balance' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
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
        $this->forge->createTable('bank_accounts');

        // 2. Cash Movements
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'bank_account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'movement_date' => [
                'type' => 'DATE',
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['Inflow', 'Outflow'],
            ],
            'category' => [
                'type'       => 'ENUM',
                'constraint' => ['CustomerReceipt', 'VendorPayment', 'Payroll', 'Transfer', 'Other'],
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true,
            ],
            'linked_journal_id' => [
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
        $this->forge->addForeignKey('bank_account_id', 'bank_accounts', 'id', 'CASCADE', 'CASCADE', 'fk_cmov_bank');
        $this->forge->addForeignKey('linked_journal_id', 'journals', 'id', 'SET NULL', 'CASCADE', 'fk_cmov_journal');
        $this->forge->createTable('cash_movements');

        // 3. Cash Flow Forecasts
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
            'horizon_start_date' => [
                'type' => 'DATE',
            ],
            'horizon_end_date' => [
                'type' => 'DATE',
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
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('cash_flow_forecasts');

        // 4. Cash Flow Forecast Lines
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
            'date' => [
                'type' => 'DATE',
            ],
            'expected_inflow' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'expected_outflow' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'source_reference' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('forecast_id', 'cash_flow_forecasts', 'id', 'CASCADE', 'CASCADE', 'fk_cffline_forecast');
        $this->forge->createTable('cash_flow_forecast_lines');
    }

    public function down()
    {
        $this->forge->dropTable('cash_flow_forecast_lines');
        $this->forge->dropTable('cash_flow_forecasts');
        $this->forge->dropTable('cash_movements');
        $this->forge->dropTable('bank_accounts');
    }
}
