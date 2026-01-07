<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStakeholderTables extends Migration
{
    public function up()
    {
        // 1. Stakeholders
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'phone' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'stakeholder_type' => ['type' => 'ENUM', 'constraint' => ['Internal', 'Client', 'Regulator', 'Vendor', 'Community']],
            'organization' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'investment_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'power_score' => ['type' => 'INT', 'constraint' => 1, 'default' => 1], // 1-5
            'interest_score' => ['type' => 'INT', 'constraint' => 1, 'default' => 1], // 1-5
            'influence_score' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true], // Computed
            'priority' => ['type' => 'ENUM', 'constraint' => ['High', 'Medium', 'Low']],
            'concerns' => ['type' => 'TEXT', 'null' => true],
            'expectations' => ['type' => 'TEXT', 'null' => true],
            'engagement_plan' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'SET NULL', 'CASCADE');
        // $this->forge->addForeignKey('investment_id', 'investments', 'id', 'SET NULL', 'CASCADE'); // assuming investments table exists
        $this->forge->createTable('stakeholders');

        // 2. Stakeholder Communications
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'stakeholder_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['Meeting', 'Email', 'Call']],
            'date' => ['type' => 'DATETIME'],
            'notes' => ['type' => 'TEXT', 'null' => true],
            'next_action' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'owner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // user_id
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('stakeholder_id', 'stakeholders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stakeholder_communications');

        // 3. Stakeholder Engagement Matrix
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'period' => ['type' => 'VARCHAR', 'constraint' => 7], // YYYY-MM
            'power_interest_chart_data' => ['type' => 'TEXT', 'null' => true], // JSON
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stakeholder_engagement_matrix');
    }

    public function down()
    {
        $this->forge->dropTable('stakeholder_engagement_matrix');
        $this->forge->dropTable('stakeholder_communications');
        $this->forge->dropTable('stakeholders');
    }
}
