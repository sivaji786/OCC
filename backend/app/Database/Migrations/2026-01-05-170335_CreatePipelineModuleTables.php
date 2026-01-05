<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePipelineModuleTables extends Migration
{
    public function up()
    {
        // Opportunities (Pipeline Projects)
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 255],
            'client_name'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'segment'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'origin_source'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'estimated_value'      => ['type' => 'DECIMAL', 'constraint' => '15,2', 'default' => 0.00],
            'currency_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'expected_start_date'  => ['type' => 'DATE', 'null' => true],
            'owner_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'current_stage'        => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Prospect'],
            'base_win_probability' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'computed_win_probability' => ['type' => 'INT', 'constraint' => 3, 'default' => 0],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('currency_id', 'currencies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('owner_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('opportunities');

        // Feasibility Studies
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'opportunity_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'scope_summary'       => ['type' => 'TEXT', 'null' => true],
            'technical_analysis'  => ['type' => 'JSON', 'null' => true],
            'financial_analysis'  => ['type' => 'JSON', 'null' => true],
            'operational_analysis'=> ['type' => 'JSON', 'null' => true],
            'risks_summary'       => ['type' => 'TEXT', 'null' => true],
            'recommendation'      => ['type' => 'TEXT', 'null' => true],
            'status'              => ['type' => 'ENUM', 'constraint' => ['Draft', 'Under Review', 'Approved', 'Rejected'], 'default' => 'Draft'],
            'version_number'      => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('opportunity_id', 'opportunities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('feasibility_studies');

        // Feasibility Workflow Steps
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'feasibility_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'step_name'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'status'         => ['type' => 'ENUM', 'constraint' => ['Not Started', 'In Progress', 'Completed'], 'default' => 'Not Started'],
            'assigned_to'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'due_date'       => ['type' => 'DATE', 'null' => true],
            'completed_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('feasibility_id', 'feasibility_studies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('feasibility_workflow_steps');

        // Scoring Models
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'description' => ['type' => 'TEXT', 'null' => true],
            'active_flag' => ['type' => 'BOOLEAN', 'default' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('scoring_models');

        // Scoring Criteria
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'scoring_model_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'weight'           => ['type' => 'DECIMAL', 'constraint' => '3,2', 'default' => 0.00],
            'max_score'        => ['type' => 'INT', 'constraint' => 5, 'default' => 100],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('scoring_model_id', 'scoring_models', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('scoring_criteria');

        // Opportunity Scores
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'opportunity_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'scoring_model_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'total_score'      => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'classification'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('opportunity_id', 'opportunities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('scoring_model_id', 'scoring_models', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('opportunity_scores');

        // Opportunity Criteria Scores
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'opportunity_score_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'criteria_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'score_value'          => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('opportunity_score_id', 'opportunity_scores', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('criteria_id', 'scoring_criteria', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('opportunity_criteria_scores');

        // Stage History
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'opportunity_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'stage_name'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'entered_at'     => ['type' => 'DATETIME', 'null' => true],
            'exited_at'      => ['type' => 'DATETIME', 'null' => true],
            'changed_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'comment'        => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('opportunity_id', 'opportunities', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('changed_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('stage_history');
    }

    public function down()
    {
        $this->forge->dropTable('stage_history');
        $this->forge->dropTable('opportunity_criteria_scores');
        $this->forge->dropTable('opportunity_scores');
        $this->forge->dropTable('scoring_criteria');
        $this->forge->dropTable('scoring_models');
        $this->forge->dropTable('feasibility_workflow_steps');
        $this->forge->dropTable('feasibility_studies');
        $this->forge->dropTable('opportunities');
    }
}
