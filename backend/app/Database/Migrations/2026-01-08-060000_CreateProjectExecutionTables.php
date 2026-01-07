<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectExecutionTables extends Migration
{
    public function up()
    {
        // 1. Project WBS
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'parent_wbs_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'wbs_code' => ['type' => 'VARCHAR', 'constraint' => 50],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'TEXT', 'null' => true],
            'level' => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'sequence' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'planned_start' => ['type' => 'DATE', 'null' => true],
            'planned_end' => ['type' => 'DATE', 'null' => true],
            'baseline_hours' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'baseline_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_wbs');

        // 2. Tasks
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'wbs_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'task_code' => ['type' => 'VARCHAR', 'constraint' => 50],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'TEXT', 'null' => true],
            'priority' => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Critical'], 'default' => 'Medium'],
            'assigned_to_user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_team_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Could link to dept or new team table
            'planned_start' => ['type' => 'DATE', 'null' => true],
            'planned_end' => ['type' => 'DATE', 'null' => true],
            'actual_start' => ['type' => 'DATE', 'null' => true],
            'actual_end' => ['type' => 'DATE', 'null' => true],
            'planned_hours' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'actual_hours' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'remaining_hours' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'status' => ['type' => 'ENUM', 'constraint' => ['NotStarted', 'InProgress', 'Review', 'Completed', 'Blocked'], 'default' => 'NotStarted'],
            'completion_pct' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'dependencies' => ['type' => 'JSON', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('wbs_id', 'project_wbs', 'id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('assigned_to_user_id', 'users', 'id', 'SET NULL', 'CASCADE'); // User table might be in different DB or schema in some setups, but assuming same here.
        $this->forge->createTable('project_tasks');

        // 3. Task Assignments (Detail level for multiple resources)
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'task_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'allocation_pct' => ['type' => 'INT', 'constraint' => 3, 'default' => 100],
            'start_date' => ['type' => 'DATE', 'null' => true],
            'end_date' => ['type' => 'DATE', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('task_id', 'project_tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('task_assignments');

        // 4. Timesheets
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'task_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'date' => ['type' => 'DATE'],
            'hours_logged' => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'description' => ['type' => 'TEXT', 'null' => true],
            'approved' => ['type' => 'BOOLEAN', 'default' => false],
            'approved_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('task_id', 'project_tasks', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('timesheets');

        // 5. Project Documents
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'wbs_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'category' => ['type' => 'ENUM', 'constraint' => ['Plan', 'Spec', 'Deliverable', 'Report', 'Other'], 'default' => 'Other'],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path' => ['type' => 'VARCHAR', 'constraint' => 1024], // Path or URL
            'version' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => '1.0'],
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'UnderReview', 'Approved', 'Obsolete'], 'default' => 'Draft'],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'approved_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'approved_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_documents');

        // 6. Change Requests
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'wbs_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'type' => ['type' => 'ENUM', 'constraint' => ['Scope', 'Schedule', 'Cost', 'Quality', 'Other'], 'default' => 'Scope'],
            'title' => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'TEXT', 'null' => true],
            'impact_assessment' => ['type' => 'JSON', 'null' => true], // Structured impact data
            'status' => ['type' => 'ENUM', 'constraint' => ['Draft', 'Submitted', 'Assessed', 'Approved', 'Rejected', 'Implemented'], 'default' => 'Draft'],
            'priority' => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Critical'], 'default' => 'Medium'],
            'requested_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('change_requests');
    }

    public function down()
    {
        $this->forge->dropTable('change_requests');
        $this->forge->dropTable('project_documents');
        $this->forge->dropTable('timesheets');
        $this->forge->dropTable('task_assignments');
        $this->forge->dropTable('project_tasks');
        $this->forge->dropTable('project_wbs');
    }
}
