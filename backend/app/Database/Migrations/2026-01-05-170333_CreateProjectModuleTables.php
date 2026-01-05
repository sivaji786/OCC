<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectModuleTables extends Migration
{
    public function up()
    {
        // Projects Table
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'code'            => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'sponsor'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'business_unit_id'=> ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sector_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'priority'        => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Critical'], 'default' => 'Medium'],
            'start_date'      => ['type' => 'DATE', 'null' => true],
            'end_date'        => ['type' => 'DATE', 'null' => true],
            'baseline_budget' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'current_budget'  => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'currency_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Not Started', 'In Progress', 'On Hold', 'Completed', 'Cancelled'], 'default' => 'Not Started'],
            'percent_complete'=> ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('business_unit_id', 'business_units', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('project_type_id', 'project_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('sector_id', 'sectors', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('currency_id', 'currencies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('projects');

        // Milestones
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'        => ['type' => 'TEXT', 'null' => true],
            'planned_start_date' => ['type' => 'DATE', 'null' => true],
            'planned_end_date'   => ['type' => 'DATE', 'null' => true],
            'actual_start_date'  => ['type' => 'DATE', 'null' => true],
            'actual_end_date'    => ['type' => 'DATE', 'null' => true],
            'percent_complete'   => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'sequence'           => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'status'             => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Pending'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('milestones');

        // Tasks
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'milestone_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'          => ['type' => 'TEXT', 'null' => true],
            'assigned_to'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'planned_hours'        => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'actual_hours'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'start_date'           => ['type' => 'DATE', 'null' => true],
            'end_date'             => ['type' => 'DATE', 'null' => true],
            'status'               => ['type' => 'ENUM', 'constraint' => ['To Do', 'In Progress', 'Done', 'Blocked'], 'default' => 'To Do'],
            'dependency_task_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('milestone_id', 'milestones', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'resource_pool', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('tasks');

        // Risks
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'category_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'probability'     => ['type' => 'INT', 'constraint' => 1, 'default' => 1],
            'impact'          => ['type' => 'INT', 'constraint' => 1, 'default' => 1],
            'risk_score'      => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'owner_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'mitigation_plan' => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Open', 'Mitigated', 'Closed'], 'default' => 'Open'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'risk_categories', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('risks');

        // Issues
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'related_task_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'description'     => ['type' => 'TEXT', 'null' => true],
            'severity'        => ['type' => 'ENUM', 'constraint' => ['Low', 'Medium', 'High', 'Critical'], 'default' => 'Medium'],
            'root_cause'      => ['type' => 'TEXT', 'null' => true],
            'action_plan'     => ['type' => 'TEXT', 'null' => true],
            'owner_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'due_date'        => ['type' => 'DATE', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Open', 'In Progress', 'Resolved', 'Closed'], 'default' => 'Open'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('related_task_id', 'tasks', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('issues');

        // Resource Assignments
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'resource_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'planned_hours'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'approved_hours'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'actual_hours'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'cost_rate'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'allocation_percent'=> ['type' => 'INT', 'constraint' => 3, 'default' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('resource_id', 'resource_pool', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('resource_assignments');

        // Project Dependencies
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'depends_on_project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'description'           => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('depends_on_project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_dependencies');
    }

    public function down()
    {
        $this->forge->dropTable('project_dependencies');
        $this->forge->dropTable('resource_assignments');
        $this->forge->dropTable('issues');
        $this->forge->dropTable('risks');
        $this->forge->dropTable('tasks');
        $this->forge->dropTable('milestones');
        $this->forge->dropTable('projects');
    }
}
