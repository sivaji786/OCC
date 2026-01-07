<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCompanyTypesToRbac extends Migration
{
    public function up()
    {
        // 1. Create company_types table
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'core_business' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('company_types', true);

        // 2. Add columns to roles table
        $fields = [
            'company_type_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'description'
            ],
            'is_super_admin' => [
                'type'    => 'BOOLEAN',
                'default' => false,
                'after'   => 'company_type_id'
            ]
        ];
        $this->forge->addColumn('roles', $fields);

        // 3. Add column to users table
        $userFields = [
            'company_type_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'role_id'
            ]
        ];
        $this->forge->addColumn('users', $userFields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'company_type_id');
        $this->forge->dropColumn('roles', ['company_type_id', 'is_super_admin']);
        $this->forge->dropTable('company_types');
    }
}
