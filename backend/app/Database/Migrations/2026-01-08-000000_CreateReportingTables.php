<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReportingTables extends Migration
{
    public function up()
    {
        // Saved Reports Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'report_type' => [
                'type' => 'ENUM',
                'constraint' => ['project_profitability', 'department_spend', 'budget_variance', 'cash_flow', 'investment_performance', 'resource_utilization', 'capital_allocation', 'financial_statements'],
            ],
            'report_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'filters' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'schedule' => [
                'type' => 'JSON',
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
        $this->forge->addKey('user_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('saved_reports');

        // Report Exports Table
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'saved_report_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'report_type' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'format' => [
                'type' => 'ENUM',
                'constraint' => ['pdf', 'excel', 'csv'],
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'completed', 'failed'],
                'default' => 'pending',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey('saved_report_id');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('saved_report_id', 'saved_reports', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('report_exports');
    }

    public function down()
    {
        $this->forge->dropTable('report_exports', true);
        $this->forge->dropTable('saved_reports', true);
    }
}
