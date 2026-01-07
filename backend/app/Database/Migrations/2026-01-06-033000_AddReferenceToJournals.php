<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReferenceToJournals extends Migration
{
    public function up()
    {
        $fields = [
            'reference' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'after'      => 'description'
            ],
            'total_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0.00,
                'after'      => 'reference'
            ],
        ];
        $this->forge->addColumn('journals', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('journals', ['reference', 'total_amount']);
    }
}
