<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCostControlTables extends Migration
{
    public function up()
    {
        // 1. Cost Centers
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
                'constraint' => ['HumanCapital', 'Overhead', 'Operations', 'Other'],
            ],
            'department_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Inactive'],
                'default'    => 'Active',
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('cost_centers');

        // 2. Cost Center Assignments
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'cost_center_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'resource_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'valid_from' => ['type' => 'DATE'],
            'valid_to' => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cost_center_id', 'cost_centers', 'id', 'CASCADE', 'CASCADE', 'fk_assign_cc');
        // $this->forge->addForeignKey('resource_id', 'resources', 'id', 'CASCADE', 'CASCADE', 'fk_assign_resource');
        $this->forge->createTable('cost_center_assignments');

        // 3. Expenses
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'cost_center_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'category' => [
                'type'       => 'ENUM',
                'constraint' => ['Salary', 'Benefit', 'VendorPayment', 'Maintenance', 'Depreciation', 'OtherOpEx'],
            ],
            'vendor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'description' => ['type' => 'VARCHAR', 'constraint' => '255'],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'currency' => ['type' => 'VARCHAR', 'constraint' => '3', 'default' => 'USD'],
            'incurred_date' => ['type' => 'DATE'],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Draft', 'Submitted', 'Approved', 'Posted', 'Rejected'],
                'default'    => 'Draft',
            ],
            'linked_journal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
             'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cost_center_id', 'cost_centers', 'id', 'RESTRICT', 'CASCADE', 'fk_expense_cc');
        $this->forge->addForeignKey('linked_journal_id', 'journals', 'id', 'SET NULL', 'CASCADE', 'fk_expense_journal');
        // $this->forge->addForeignKey('project_id', 'projects', 'id', 'SET NULL', 'CASCADE', 'fk_expense_project');
        $this->forge->createTable('expenses');

        // 4. Expense Approval Workflow
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'expense_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'approver_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Pending', 'Approved', 'Rejected'],
                'default'    => 'Pending',
            ],
            'comment' => ['type' => 'TEXT', 'null' => true],
            'action_date' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('expense_id', 'expenses', 'id', 'CASCADE', 'CASCADE', 'fk_workflow_expense');
        $this->forge->createTable('expense_approval_workflow');

        // 5. Procurement Requests
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'requester_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'vendor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'description' => ['type' => 'TEXT'],
            'estimated_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Draft', 'Submitted', 'Approved', 'Ordered', 'Received', 'Closed'],
                'default'    => 'Draft',
            ],
            'linked_project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('procurement_requests');

        // 6. Overhead Allocations
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'period' => ['type' => 'VARCHAR', 'constraint' => '7'], // YYYY-MM
            'source_cost_center_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'target_project_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'target_cost_center_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'allocation_basis' => [
                'type'       => 'ENUM',
                'constraint' => ['Headcount', 'Revenue', 'DirectCost', 'Custom'],
            ],
            'allocation_percentage' => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'amount' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'linked_journal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('source_cost_center_id', 'cost_centers', 'id', 'RESTRICT', 'CASCADE', 'fk_alloc_source_cc');
        $this->forge->addForeignKey('linked_journal_id', 'journals', 'id', 'SET NULL', 'CASCADE', 'fk_alloc_journal');
        $this->forge->createTable('overhead_allocations');
    }

    public function down()
    {
        $this->forge->dropTable('overhead_allocations');
        $this->forge->dropTable('procurement_requests');
        $this->forge->dropTable('expense_approval_workflow');
        $this->forge->dropTable('expenses');
        $this->forge->dropTable('cost_center_assignments');
        $this->forge->dropTable('cost_centers');
    }
}
