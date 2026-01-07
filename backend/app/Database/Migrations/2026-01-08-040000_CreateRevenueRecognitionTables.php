<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRevenueRecognitionTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'contract_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'period' => [
                'type'       => 'VARCHAR',
                'constraint' => '7', // YYYY-MM
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'recognition_type' => [
                'type'       => 'ENUM',
                'constraint' => ['TimeMaterial', 'FixedStraightLine', 'PercentComplete'],
            ],
            'linked_journal_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'notes' => [
                'type'       => 'TEXT',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('contract_id', 'contracts', 'id', 'RESTRICT', 'CASCADE');
        // $this->forge->addForeignKey('linked_journal_id', 'journals', 'id', 'SET NULL', 'CASCADE'); // Assuming journals table exists
        $this->forge->createTable('revenue_recognition_events');
    }

    public function down()
    {
        $this->forge->dropTable('revenue_recognition_events');
    }
}
