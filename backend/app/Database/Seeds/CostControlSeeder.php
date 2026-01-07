<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CostControlSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Cost Centers
        $costCenterModel = new \App\Models\CostCenterModel();
        
        // Detailed check if we already have data to avoid duplicates/errors
        if ($costCenterModel->countAll() == 0) {
            $costCenters = [
                [
                    'code' => 'CC-001',
                    'name' => 'Headquarters',
                    'description' => 'Main office expenses',
                    'type' => 'Overhead',
                    'status' => 'Active',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'code' => 'CC-002',
                    'name' => 'IT Department',
                    'description' => 'IT infrastructure and licenses',
                    'type' => 'Operations',
                    'status' => 'Active',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                 [
                    'code' => 'CC-003',
                    'name' => 'HR Department',
                    'description' => 'Human Resources related costs',
                    'type' => 'HumanCapital',
                    'status' => 'Active',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
            ];
            $costCenterModel->insertBatch($costCenters);
        }

        // Get IDs for foreign keys using findColumn which returns an array
        $ccIds = $costCenterModel->findColumn('id');
        $hqId = $ccIds[0] ?? 1; // Fallback to 1 if empty (though we just seeded)

        // 2. Seed Expenses
        $expenseModel = new \App\Models\ExpenseModel();
        if ($expenseModel->countAll() == 0) {
            $expenses = [
                 [
                    'cost_center_id' => $hqId,
                    'category' => 'Maintenance',
                    'description' => 'Office HVAC Repair',
                    'amount' => 500.00,
                    'currency' => 'USD',
                    'incurred_date' => date('Y-m-d'),
                    'status' => 'Posted',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'cost_center_id' => $hqId,
                    'category' => 'OtherOpEx',
                    'description' => 'Office Supplies',
                    'amount' => 150.25,
                    'currency' => 'USD',
                    'incurred_date' => date('Y-m-d', strtotime('-2 days')),
                    'status' => 'Approved',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                [
                     'cost_center_id' => $hqId,
                    'category' => 'VendorPayment',
                    'description' => 'Cleaning Service - Jan',
                    'amount' => 1200.00,
                    'currency' => 'USD',
                    'incurred_date' => date('Y-m-d', strtotime('-5 days')),
                    'status' => 'Draft',
                    'created_at' => date('Y-m-d H:i:s'),
                ]
            ];
            $expenseModel->insertBatch($expenses);
        }

        // 3. Seed Procurement Requests
        $procurementModel = new \App\Models\ProcurementRequestModel();
        if ($procurementModel->countAll() == 0) {
            $requests = [
                [
                    'requester_id' => 1, // Assumes user ID 1 exists
                    'description' => 'New Laptops for Dev Team',
                    'estimated_amount' => 5000.00,
                    'status' => 'Submitted',
                    'created_at' => date('Y-m-d H:i:s'),
                ],
                [
                    'requester_id' => 1,
                    'description' => 'Office Chairs Replacement',
                    'estimated_amount' => 1200.00,
                    'status' => 'Draft',
                     'created_at' => date('Y-m-d H:i:s'),
                ]
            ];
            $procurementModel->insertBatch($requests);
        }
    }
}
