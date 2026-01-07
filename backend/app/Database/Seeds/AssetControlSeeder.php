<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AssetControlSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Assets
        $assets = [
            [
                'name' => 'HQ Building A',
                'details' => json_encode(['description' => 'Main Headquarters in NY.']), // description -> details (JSON)
                'asset_code' => 'RE-NY-001',
                'category' => 'RealEstate',
                'acquisition_date' => '2015-06-01',
                'acquisition_cost' => 15000000.00,
                'currency' => 'USD',
                // 'useful_life_years' => 30, // Unknown column in assets (it's in depreciation_schedules)
                'location_id' => 1,
                // 'department_id' => 1, // Unknown column
                'status' => 'Active',
                // 'current_condition' => 'Good', // Unknown column (maybe put in details)
            ],
            [
                'name' => 'Server Rack Cluster X1',
                'details' => json_encode(['description' => 'Data Center Main Cluster.', 'condition' => 'Excellent']),
                'asset_code' => 'IT-DC-055',
                'category' => 'IT',
                'acquisition_date' => '2023-01-15',
                'acquisition_cost' => 250000.00,
                'currency' => 'USD',
                // 'useful_life_years' => 5,
                'location_id' => 1,
                // 'department_id' => 2,
                'status' => 'Active',
                // 'current_condition' => 'Excellent',
            ],
            [
                'name' => 'Company Fleet Sedan',
                'details' => json_encode(['description' => 'Executive Transport.', 'condition' => 'Fair']),
                'asset_code' => 'VH-009',
                'category' => 'Vehicle',
                'acquisition_date' => '2022-11-20',
                'acquisition_cost' => 45000.00,
                'currency' => 'USD',
                // 'useful_life_years' => 7,
                'location_id' => 1,
                // 'department_id' => 1,
                'status' => 'Maintenance',
                // 'current_condition' => 'Fair',
            ]
        ];

        foreach ($assets as $asset) {
            $existing = $db->table('assets')->where('asset_code', $asset['asset_code'])->get()->getRow();
            if ($existing) {
                $assetId = $existing->id;
            } else {
                $db->table('assets')->insert($asset);
                $assetId = $db->insertID();
            }

            // 2. Schedule Maintenance (Mock)
            if ($asset['category'] === 'Vehicle') {
                $existingTask = $db->table('asset_maintenance_schedules')->where(['asset_id' => $assetId, 'task_name' => '50k Mile Service'])->get()->getRow();
                if (!$existingTask) {
                    $db->table('asset_maintenance_schedules')->insert([
                        'asset_id' => $assetId,
                        // 'maintenance_type' => 'Preventive', // Removed
                        'task_name' => '50k Mile Service',
                        'frequency' => 'AdHoc',
                        // 'scheduled_date' => date('Y-m-d', strtotime('+5 days')), // Removed
                        'next_due_date' => date('Y-m-d', strtotime('+5 days')),
                        'assigned_to' => 'External Vendor',
                        'created_at' => date('Y-m-d H:i:s'), 
                    ]);
                }
            }
        }
    }
}
