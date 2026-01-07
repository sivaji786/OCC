<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJournalLinkingColumns extends Migration
{
    public function up()
    {
        // Add linked_journal_id to invoices table
        if (!$this->db->fieldExists('linked_journal_id', 'invoices')) {
            $this->forge->addColumn('invoices', [
                'linked_journal_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'status'
                ]
            ]);
        }

        // Add linked_journal_id to expenses table
        if (!$this->db->fieldExists('linked_journal_id', 'expenses')) {
            $this->forge->addColumn('expenses', [
                'linked_journal_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'status'
                ]
            ]);
        }

        // Add linked_journal_id to depreciation_entries table
        if (!$this->db->fieldExists('linked_journal_id', 'depreciation_entries')) {
            $this->forge->addColumn('depreciation_entries', [
                'linked_journal_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'book_value'
                ]
            ]);
        }

        // Add linked_journal_id to overhead_allocations table
        if (!$this->db->fieldExists('linked_journal_id', 'overhead_allocations')) {
            $this->forge->addColumn('overhead_allocations', [
                'linked_journal_id' => [
                    'type' => 'INT',
                    'constraint' => 11,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'amount'
                ]
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('linked_journal_id', 'invoices')) {
            $this->forge->dropColumn('invoices', 'linked_journal_id');
        }

        if ($this->db->fieldExists('linked_journal_id', 'expenses')) {
            $this->forge->dropColumn('expenses', 'linked_journal_id');
        }

        if ($this->db->fieldExists('linked_journal_id', 'depreciation_entries')) {
            $this->forge->dropColumn('depreciation_entries', 'linked_journal_id');
        }

        if ($this->db->fieldExists('linked_journal_id', 'overhead_allocations')) {
            $this->forge->dropColumn('overhead_allocations', 'linked_journal_id');
        }
    }
}
