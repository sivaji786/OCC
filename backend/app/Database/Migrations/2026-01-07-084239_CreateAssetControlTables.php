<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAssetControlTables extends Migration
{
    public function up()
    {
        // 1. Assets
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
            'asset_code' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'category' => [ // e.g., RealEstate, Vehicle, Equipment, IT
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Maintenance', 'Disposed', 'WrittenOff'],
                'default'    => 'Active',
            ],
            'acquisition_date' => [
                'type' => 'DATE',
            ],
            'acquisition_cost' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'currency' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'default'    => 'USD',
            ],
            'location_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'custodian' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'details' => [
                'type' => 'TEXT', // JSON
                'null' => true,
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
        $this->forge->createTable('assets', true);

        // 2. Asset Lifecycle Events
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'asset_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'event_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Maintenance', 'Repair', 'Upgrade', 'Disposal', 'Transfer', 'Valuation'],
            ],
            'event_date' => [
                'type' => 'DATE',
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'cost' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'performed_by' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('asset_id', 'assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_lifecycle_events', true);

        // 3. Depreciation Schedules
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'asset_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'method' => [
                'type'       => 'ENUM',
                'constraint' => ['StraightLine', 'DecliningBalance', 'SumOfDigits'],
            ],
            'useful_life_years' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'salvage_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
            ],
            'start_date' => [
                'type' => 'DATE',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Completed', 'Suspended'],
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
        $this->forge->addForeignKey('asset_id', 'assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('depreciation_schedules', true);

        // 4. Depreciation Entries
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'schedule_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'period_start' => [
                'type' => 'DATE',
            ],
            'period_end' => [
                'type' => 'DATE',
            ],
            'depreciation_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'accumulated_depreciation' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'book_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('schedule_id', 'depreciation_schedules', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('depreciation_entries', true);

        // 5. Asset Maintenance Schedules
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'asset_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'task_name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'frequency' => [
                'type'       => 'ENUM',
                'constraint' => ['Daily', 'Weekly', 'Monthly', 'Quarterly', 'Yearly', 'AdHoc'],
            ],
            'next_due_date' => [
                'type' => 'DATE',
            ],
            'assigned_to' => [ // User ID or Name
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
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
        $this->forge->addForeignKey('asset_id', 'assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_maintenance_schedules', true);

        // 6. Asset Performance Records
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'asset_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'period_start' => [
                'type' => 'DATE',
            ],
            'period_end' => [
                'type' => 'DATE',
            ],
            'metric_name' => [ // e.g., Uptime, RevenueGenerated, Utilization
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'metric_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'unit' => [
                'type'       => 'VARCHAR',
                'constraint' => '50', // e.g., Hours, USD, %
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('asset_id', 'assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_performance_records', true);
    }

    public function down()
    {
        $this->forge->dropTable('asset_performance_records');
        $this->forge->dropTable('asset_maintenance_schedules');
        $this->forge->dropTable('depreciation_entries');
        $this->forge->dropTable('depreciation_schedules');
        $this->forge->dropTable('asset_lifecycle_events');
        $this->forge->dropTable('assets');
    }
}
