<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSupplyChainTables extends Migration
{
    public function up()
    {
        // 1. Vendor Licenses (Extension of Partners or standalone? let's link to partners table if it exists, else standalone)
        // Assuming 'partners' table exists from Phase 4.
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'license_type' => ['type' => 'VARCHAR', 'constraint' => 100],
            'license_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'issue_date' => ['type' => 'DATE', 'null' => true],
            'expiry_date' => ['type' => 'DATE'],
            'status' => ['type' => 'ENUM', 'constraint' => ['Active', 'Expired', 'Suspended'], 'default' => 'Active'],
            'renewal_alert_days' => ['type' => 'INT', 'default' => 30],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('vendor_licenses');

        // 2. Inventory Items
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'item_code' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'category' => ['type' => 'VARCHAR', 'constraint' => 100],
            'unit' => ['type' => 'VARCHAR', 'constraint' => 20], // pcs, kg, ltr
            'current_stock' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'min_stock' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'max_stock' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'reorder_point' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'lead_time_days' => ['type' => 'INT', 'default' => 0],
            'unit_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'valuation_method' => ['type' => 'ENUM', 'constraint' => ['FIFO', 'LIFO', 'WeightedAvg'], 'default' => 'FIFO'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('inventory_items');

        // 3. Purchase Orders
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'po_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'vendor_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Links to partners
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'issue_date' => ['type' => 'DATE'],
            'expected_delivery_date' => ['type' => 'DATE', 'null' => true],
            'line_items' => ['type' => 'JSON'], // Array of {item_id, qty, unit_price}
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'Issued', 'PartiallyReceived', 'Received', 'Closed', 'Cancelled'], 'default' => 'Draft'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('vendor_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('purchase_orders');

        // 4. Inventory Transactions
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['Receipt', 'Issue', 'Adjustment', 'Return'], 'default' => 'Receipt'],
            'quantity' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'unit_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2'],
            'reference_po_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'reference_project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // For issues
            'date' => ['type' => 'DATETIME'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('item_id', 'inventory_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('inventory_transactions');

        // 5. Procurement Contracts
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'contract_number' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'vendor_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['Framework', 'Spot', 'Service'], 'default' => 'Framework'],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'start_date' => ['type' => 'DATE'],
            'end_date' => ['type' => 'DATE'],
            'min_commitment_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'ceiling_amount' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'Active', 'Expired', 'Terminated'], 'default' => 'Draft'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('vendor_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('procurement_contracts');
    }

    public function down()
    {
        $this->forge->dropTable('procurement_contracts');
        $this->forge->dropTable('inventory_transactions');
        $this->forge->dropTable('purchase_orders');
        $this->forge->dropTable('inventory_items');
        $this->forge->dropTable('vendor_licenses');
    }
}
