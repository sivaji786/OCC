<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class P1FeaturesSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Depreciation Schedules & Entries
        $assets = $db->table('assets')->get()->getResultArray();
        foreach ($assets as $asset) {
            // Check if schedule exists
            $existing = $db->table('depreciation_schedules')->where('asset_id', $asset['id'])->get()->getRow();
            
            if (!$existing) {
                // Determine method based on asset type (Mock logic)
                $method = ($asset['category'] === 'Vehicle') ? 'DecliningBalance' : 'StraightLine';
                $life = ($asset['category'] === 'RealEstate') ? 30 : (($asset['category'] === 'IT') ? 5 : 7);
                
                $data = [
                    'asset_id' => $asset['id'],
                    'method' => $method,
                    'useful_life_years' => $life,
                    'salvage_value' => $asset['acquisition_cost'] * 0.1, // 10% salvage
                    'start_date' => $asset['acquisition_date'],
                    'status' => 'Active',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                
                $db->table('depreciation_schedules')->insert($data);
                $scheduleId = $db->insertID();
                
                // Seed generic first entry
                $db->table('depreciation_entries')->insert([
                    'schedule_id' => $scheduleId,
                    'period_start' => $asset['acquisition_date'],
                    'period_end' => date('Y-m-d', strtotime($asset['acquisition_date'] . ' + 1 month')),
                    'depreciation_amount' => ($asset['acquisition_cost'] - $data['salvage_value']) / ($life * 12),
                    'accumulated_depreciation' => ($asset['acquisition_cost'] - $data['salvage_value']) / ($life * 12),
                    'book_value' => $asset['acquisition_cost'] - (($asset['acquisition_cost'] - $data['salvage_value']) / ($life * 12)),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        // 2. Overhead Allocations
        // Ensure indirect and direct cost centers exist
        $indirectCC = $db->table('cost_centers')->where('type', 'Overhead')->get()->getRow();
        $directCC = $db->table('cost_centers')->where('type', 'Operations')->get()->getRow();

        if ($indirectCC && $directCC) {
             $db->table('overhead_allocations')->insert([
                 'period' => date('Y-m'),
                 'source_cost_center_id' => $indirectCC->id,
                 'target_cost_center_id' => $directCC->id,
                 'allocation_basis' => 'Headcount',
                 'allocation_percentage' => 30.5,
                 'amount' => 1500.00,
                 'linked_journal_id' => null, // Can link if journals seeded
             ]);
        }

        // 3. Contracts & Revenue
        $contracts = $db->table('contracts')->get()->getResultArray();
        if (empty($contracts)) {
             // Seed checks if MainSeeder didn't calls FinancialSeeder or it was empty.
             // Usually FinancialSeeder might handle it.
             // If empty, let's add one.
             $db->table('contracts')->insert([
                 'contract_number' => 'CTR-DEMO-001',
                 'customer_id' => 1,
                 'contract_type' => 'Fixed',
                 'start_date' => date('Y-01-01'),
                 'end_date' => date('Y-12-31'),
                 'total_value' => 120000.00,
                 'currency' => 'USD',
                 'status' => 'Active',
                 'created_at' => date('Y-m-d H:i:s')
             ]);
             $contractId = $db->insertID();
        } else {
            $contractId = $contracts[0]['id'];
        }

        // Seed Recognition Event
        $db->table('revenue_recognition_events')->insert([
            'contract_id' => $contractId,
            'period' => date('Y-m'),
            'amount' => 10000.00, // 120k / 12
            'recognition_type' => 'FixedStraightLine',
            'notes' => 'Seeded recognition',
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        // 4. Notifications
        $users = $db->table('users')->get()->getResultArray();
        if (!empty($users)) {
            $userId = $users[0]['id'];
            $db->table('notifications')->insert([
                'user_id' => $userId,
                'type' => 'info',
                'category' => 'system',
                'title' => 'System Update',
                'message' => 'P1 Features have been deployed successfully.',
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            // Preferences
            $db->table('notification_preferences')->insert([
                'user_id' => $userId,
                'category' => 'system',
                'email_enabled' => 1,
                'in_app_enabled' => 1,
                'sms_enabled' => 0
            ]);
        }

    }
}
