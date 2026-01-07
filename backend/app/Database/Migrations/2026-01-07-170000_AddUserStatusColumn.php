<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserStatusColumn extends Migration
{
    public function up()
    {
        // Add status column to users table
        $this->forge->addColumn('users', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['active', 'suspended'],
                'default' => 'active',
                'after' => 'company_type_id'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'status');
    }
}
