<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOperationsTables extends Migration
{
    public function up()
    {
        // 1. SOPs
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code' => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'category' => ['type' => 'VARCHAR', 'constraint' => 100],
            'version' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '1.0'],
            'effective_date' => ['type' => 'DATE'],
            'content' => ['type' => 'TEXT'], // Markdown or HTML
            'steps' => ['type' => 'JSON', 'null' => true], // Structured steps
            'owner_department' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'frequency' => ['type' => 'ENUM', 'constraint' => ['AdHoc', 'Daily', 'Weekly', 'Monthly', 'Quarterly'], 'default' => 'AdHoc'],
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'UnderReview', 'Approved', 'Obsolete'], 'default' => 'Draft'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('sops');

        // 2. Process Workflows
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'trigger_type' => ['type' => 'ENUM', 'constraint' => ['Manual', 'Scheduled', 'Event'], 'default' => 'Manual'],
            'steps' => ['type' => 'JSON'], 
            'params' => ['type' => 'JSON', 'null' => true],
            'active' => ['type' => 'BOOLEAN', 'default' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('process_workflows');

        // 3. Capacity Plans
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'planning_period' => ['type' => 'VARCHAR', 'constraint' => 7], // YYYY-MM
            'department_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // Link to departments
            'workforce_required' => ['type' => 'INT', 'default' => 0],
            'workforce_available' => ['type' => 'INT', 'default' => 0],
            'equipment_required' => ['type' => 'JSON', 'null' => true],
            'budget_required' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('capacity_plans');

        // 4. Performance KPIs (Performance Scorecards)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'department_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'kpi_code' => ['type' => 'VARCHAR', 'constraint' => 50],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'target_value' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'threshold_value' => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'actual_value' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'period' => ['type' => 'VARCHAR', 'constraint' => 7], // YYYY-MM
            'status' => ['type' => 'ENUM', 'constraint' => ['Green', 'Yellow', 'Red'], 'default' => 'Green'],
            'trend' => ['type' => 'ENUM', 'constraint' => ['Up', 'Down', 'Stable'], 'default' => 'Stable'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('performance_kpis');

        // 5. Operational Risks
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'risk_code' => ['type' => 'VARCHAR', 'constraint' => 50],
            'category' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT'],
            'likelihood' => ['type' => 'INT', 'constraint' => 1, 'default' => 1], // 1-5
            'impact' => ['type' => 'INT', 'constraint' => 1, 'default' => 1], // 1-5
            'risk_score' => ['type' => 'INT', 'constraint' => 3, 'default' => 1], // Likelihood * Impact
            'owner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'mitigation_plan' => ['type' => 'TEXT', 'null' => true],
            'status' => ['type' => 'ENUM', 'constraint' => ['Active', 'Mitigated', 'Closed'], 'default' => 'Active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('operational_risks');
    }

    public function down()
    {
        $this->forge->dropTable('operational_risks');
        $this->forge->dropTable('performance_kpis');
        $this->forge->dropTable('capacity_plans');
        $this->forge->dropTable('process_workflows');
        $this->forge->dropTable('sops');
    }
}
