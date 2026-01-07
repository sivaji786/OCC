<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePartnerPortalTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_email' => ['type' => 'VARCHAR', 'constraint' => 255],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255], // Added for login
            'portal_access_token' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'access_level' => ['type' => 'ENUM', 'constraint' => ['ViewOnly', 'EditOwnData', 'Full']],
            'expires_at' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_portal_access');
    }

    public function down()
    {
        $this->forge->dropTable('partner_portal_access');
    }
}
