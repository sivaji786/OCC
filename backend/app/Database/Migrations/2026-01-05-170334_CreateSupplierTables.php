<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSupplierTables extends Migration
{
    public function up()
    {
        // Suppliers
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'type'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'contact_info' => ['type' => 'TEXT', 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive', 'Blacklisted'], 'default' => 'Active'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('suppliers');

        // Supplier Licenses
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'license_type'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'license_number' => ['type' => 'VARCHAR', 'constraint' => 100],
            'issue_date'     => ['type' => 'DATE', 'null' => true],
            'expiry_date'    => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'suppliers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supplier_licenses');

        // Supplier Contracts
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'contract_value'    => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'start_date'        => ['type' => 'DATE', 'null' => true],
            'end_date'          => ['type' => 'DATE', 'null' => true],
            'sla_description'   => ['type' => 'TEXT', 'null' => true],
            'penalty_terms'     => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'suppliers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supplier_contracts');

        // Supplier Evaluations
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'evaluation_date'      => ['type' => 'DATE', 'null' => true],
            'technical_rating'     => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'delivery_rating'      => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'communication_rating' => ['type' => 'INT', 'constraint' => 2, 'default' => 0],
            'overall_score'        => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0.00],
            'comments'             => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'suppliers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supplier_evaluations');

        // Supplier Financials
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'invoice_number' => ['type' => 'VARCHAR', 'constraint' => 100],
            'invoice_date'   => ['type' => 'DATE', 'null' => true],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid', 'Overdue'], 'default' => 'Pending'],
            'payment_date'   => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'suppliers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('supplier_financials');
    }

    public function down()
    {
        $this->forge->dropTable('supplier_financials');
        $this->forge->dropTable('supplier_evaluations');
        $this->forge->dropTable('supplier_contracts');
        $this->forge->dropTable('supplier_licenses');
        $this->forge->dropTable('suppliers');
    }
}
