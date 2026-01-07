<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePartnershipTables extends Migration
{
    public function up()
    {
        // 1. Partners
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_code' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'type' => ['type' => 'ENUM', 'constraint' => ['Vendor', 'Strategic', 'JV', 'Alliance']],
            'industry' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'geography_focus' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'contact_person' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'tier' => ['type' => 'ENUM', 'constraint' => ['Tier1', 'Tier2', 'Tier3'], 'default' => 'Tier3'],
            'relationship_status' => ['type' => 'ENUM', 'constraint' => ['Prospect', 'Active', 'Inactive'], 'default' => 'Prospect'],
            'credit_rating' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'risk_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'performance_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('partners');

        // 2. Partner Contacts
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'contact_name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'role' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'is_primary' => ['type' => 'BOOLEAN', 'default' => false],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_contacts');

        // 3. Partner Documents
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'category' => ['type' => 'ENUM', 'constraint' => ['Agreement', 'SLA', 'NDA', 'Financial']],
            'file_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'version' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => '1.0'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_documents');

        // 4. Partnership Agreements
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'agreement_number' => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['Vendor', 'JV', 'RevenueShare', 'Strategic']],
            'start_date' => ['type' => 'DATE'],
            'end_date' => ['type' => 'DATE', 'null' => true],
            'total_value' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'currency' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'USD'],
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'Active', 'Expired', 'Terminated']],
            'revenue_share_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'profit_share_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'governance_terms' => ['type' => 'TEXT', 'null' => true], // JSON
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partnership_agreements');

        // 5. JV Projects
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jv_type' => ['type' => 'ENUM', 'constraint' => ['Equity', 'Contractual']],
            'ownership_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'governance_structure' => ['type' => 'TEXT', 'null' => true],
            'reporting_frequency' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'board_seats' => ['type' => 'INT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('jv_projects');

        // 6. Partner Performance Metrics
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'period' => ['type' => 'VARCHAR', 'constraint' => 7], // YYYY-MM
            'metric_type' => ['type' => 'ENUM', 'constraint' => ['Delivery', 'Quality', 'Finance']],
            'target_value' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'actual_value' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'score' => ['type' => 'DECIMAL', 'constraint' => '5,2'], // 0-100
            'comments' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_performance_metrics');
        
         // 7. Partner Communications
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['General', 'Project']],
            'channel' => ['type' => 'ENUM', 'constraint' => ['Chat', 'Email']],
            'message' => ['type' => 'TEXT'],
            'sent_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // user_id
            'sent_at' => ['type' => 'DATETIME'],
            'is_read' => ['type' => 'BOOLEAN', 'default' => false],
             'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('project_id', 'projects', 'id', 'SET NULL', 'CASCADE'); // Optional
        $this->forge->createTable('partner_communications');
    }

    public function down()
    {
        $this->forge->dropTable('partner_communications');
        $this->forge->dropTable('partner_performance_metrics');
        $this->forge->dropTable('jv_projects');
        $this->forge->dropTable('partnership_agreements');
        $this->forge->dropTable('partner_documents');
        $this->forge->dropTable('partner_contacts');
        $this->forge->dropTable('partners');
    }
}
