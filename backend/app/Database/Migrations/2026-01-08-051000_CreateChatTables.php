<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateChatTables extends Migration
{
    public function up()
    {
        // 1. Partner Chat Rooms
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'partner_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'project_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'name' => ['type' => 'VARCHAR', 'constraint' => 255],
            'type' => ['type' => 'ENUM', 'constraint' => ['General', 'Project']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'last_activity' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('partner_id', 'partners', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('partner_chat_rooms');

        // 2. Chat Participants
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'chat_room_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // Internal user
            'partner_contact_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // External partner contact if needed, or unify user model
            'role' => ['type' => 'ENUM', 'constraint' => ['Admin', 'Member']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('chat_room_id', 'partner_chat_rooms', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('chat_participants');

        // 3. Chat Messages
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'chat_room_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'sender_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true], // User ID or Participant ID? Let's assume User ID for now or manage via type
            'sender_type' => ['type' => 'ENUM', 'constraint' => ['Internal', 'Partner']],
            'message' => ['type' => 'TEXT'],
            'attachments' => ['type' => 'TEXT', 'null' => true], // JSON or path
            'sent_at' => ['type' => 'DATETIME'],
            'is_read_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('chat_room_id', 'partner_chat_rooms', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('chat_messages');
    }

    public function down()
    {
        $this->forge->dropTable('chat_messages');
        $this->forge->dropTable('chat_participants');
        $this->forge->dropTable('partner_chat_rooms');
    }
}
