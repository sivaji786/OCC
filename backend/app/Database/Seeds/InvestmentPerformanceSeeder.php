<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InvestmentPerformanceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'period_date' => '2024-03-31',
                'invested_amount' => 1250000.00,
                'realized_return' => 156250.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 12.5,
                'notes' => 'Q1 2024 Performance',
                'created_at' => '2024-04-01 00:00:00',
            ],
            [
                'period_date' => '2024-06-30',
                'invested_amount' => 1875000.00,
                'realized_return' => 253125.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 13.5,
                'notes' => 'Q2 2024 Performance',
                'created_at' => '2024-07-01 00:00:00',
            ],
            [
                'period_date' => '2024-09-30',
                'invested_amount' => 2340000.00,
                'realized_return' => 327600.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 14.0,
                'notes' => 'Q3 2024 Performance',
                'created_at' => '2024-10-01 00:00:00',
            ],
            [
                'period_date' => '2024-12-31',
                'invested_amount' => 2680000.00,
                'realized_return' => 401200.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 15.0,
                'notes' => 'Q4 2024 Performance',
                'created_at' => '2025-01-01 00:00:00',
            ],
            [
                'period_date' => '2025-03-31',
                'invested_amount' => 3125000.00,
                'realized_return' => 484375.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 15.5,
                'notes' => 'Q1 2025 Performance',
                'created_at' => '2025-04-01 00:00:00',
            ],
            [
                'period_date' => '2025-06-30',
                'invested_amount' => 3450000.00,
                'realized_return' => 552000.00,
                'unrealized_gain_loss' => 0.00,
                'roi_percentage' => 16.0,
                'notes' => 'Q2 2025 Performance',
                'created_at' => '2025-07-01 00:00:00',
            ],
        ];

        // Clear existing data
        $this->db->table('investment_performance_records')->truncate();

        // Insert new data
        $this->db->table('investment_performance_records')->insertBatch($data);

        echo "Investment performance records seeded successfully!\n";
        echo "Inserted " . count($data) . " performance records.\n";
    }
}
