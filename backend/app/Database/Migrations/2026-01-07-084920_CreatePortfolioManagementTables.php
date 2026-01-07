<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePortfolioManagementTables extends Migration
{
    public function up()
    {
        // 1. Investment Portfolios
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'manager_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'strategy' => [ // e.g., Growth, Income, Balanced, Aggressive
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'benchmark' => [ // e.g., S&P500, MSCI World
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
            ],
            'base_currency' => [
                'type'       => 'VARCHAR',
                'constraint' => '3',
                'default'    => 'USD',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Closed', 'Rebalancing'],
                'default'    => 'Active',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('investment_portfolios', true);

        // 2. Portfolio Assets (Constituents)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'portfolio_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'asset_type' => [
                'type'       => 'ENUM',
                'constraint' => ['Equity', 'Bond', 'RealEstate', 'Cash', 'Alternative', 'Fund'],
            ],
            'related_asset_id' => [ // Optional link to Assets module
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'external_symbol' => [ // e.g., AAPL, GOOGL
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
            ],
            'name' => [ // Display name if not linked or explicit
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'quantity' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,4', // Fractional shares possible
                'default'    => 0,
            ],
            'acquisition_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'acquisition_date' => [
                'type' => 'DATE',
            ],
            'current_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'weight_percentage' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2', // 100.00
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('portfolio_id', 'investment_portfolios', 'id', 'CASCADE', 'CASCADE');
        // $this->forge->addForeignKey('related_asset_id', 'assets', 'id', 'SET NULL', 'CASCADE'); // Optional
        $this->forge->createTable('portfolio_assets', true);

        // 3. Asset Valuation Records (Historical)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'portfolio_asset_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'valuation_date' => [
                'type' => 'DATE',
            ],
            'valuation_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'method' => [
                'type'       => 'ENUM',
                'constraint' => ['Market', 'DCF', 'BookValue', 'Appraisal'],
            ],
            'valuer' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('portfolio_asset_id', 'portfolio_assets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_valuation_records', true);

        // 4. Asset Risk Exposures
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'portfolio_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'risk_category' => [ // String for flexibility or ID if Risk Module fully integrated
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'exposure_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
            ],
            'exposure_percentage' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'mitigation_strategy' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('portfolio_id', 'investment_portfolios', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asset_risk_exposures', true);
    }

    public function down()
    {
        $this->forge->dropTable('asset_risk_exposures');
        $this->forge->dropTable('asset_valuation_records');
        $this->forge->dropTable('portfolio_assets');
        $this->forge->dropTable('investment_portfolios');
    }
}
