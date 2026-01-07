<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRbacTables extends Migration
{
    public function up()
    {
        // 1. Company Types Table
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'core_business' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('company_types', true);

        // 2. Roles Table
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'company_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Nullable for global roles if any
            'is_super_admin'  => ['type' => 'BOOLEAN', 'default' => false],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('company_type_id', 'company_types', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('roles', true);

        // 3. Rights Table (Permissions)
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true], // e.g., projects.create
            'module'      => ['type' => 'VARCHAR', 'constraint' => 50], // e.g., projects
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('rights', true);

        // 4. Role Rights (Pivot)
        $this->forge->addField([
            'role_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'right_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('right_id', 'rights', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('role_rights', true);

        // 5. User Roles (Pivot)
        $this->forge->addField([
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('user_roles', true);
        
        // 6. Update Users Table to include company_type_id
        // Using Forge to add column if not exists
        $fields = [
            'company_type_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true, 'after' => 'role_id']
        ];
        $this->forge->addColumn('users', $fields);
        // Note: Adding FK for users.company_type_id might be tricky if data exists, skipping explicit FK constraint via forge for now to avoid errors on existing nulls, or can execute raw SQL. Simple int column is safe.
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'company_type_id');
        $this->forge->dropTable('user_roles');
        $this->forge->dropTable('role_rights');
        $this->forge->dropTable('rights');
        $this->forge->dropTable('roles');
        $this->forge->dropTable('company_types');
    }
}
