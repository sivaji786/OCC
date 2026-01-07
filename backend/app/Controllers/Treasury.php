<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BankAccountModel;
use App\Models\CashMovementModel;

class Treasury extends ResourceController
{
    protected $bankAccountModel;
    protected $cashMovementModel;

    public function __construct()
    {
        $this->bankAccountModel = new BankAccountModel();
        $this->cashMovementModel = new CashMovementModel();
    }

    // --- Bank Accounts ---

    public function getBankAccounts()
    {
        $data = $this->bankAccountModel->findAll();
        return $this->respond($data);
    }

    public function createBankAccount()
    {
        $data = $this->request->getJSON(true);
        if ($this->bankAccountModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->bankAccountModel->errors());
    }

    // --- Cash Movements ---

    public function getCashMovements()
    {
        $data = $this->cashMovementModel->findAll();
        return $this->respond($data);
    }

    // --- Dashboard / Analysis ---

    public function getCashPosition()
    {
        $accounts = $this->bankAccountModel->findAll();
        $totalBalance = 0;
        $breakdown = [];

        foreach ($accounts as $account) {
            $totalBalance += $account['current_balance'];
            $currency = $account['currency'];
            if (!isset($breakdown[$currency])) $breakdown[$currency] = 0;
            $breakdown[$currency] += $account['current_balance'];
        }

        // Calculate Monthly Trends (Last 6 months)
        $history = $this->getCashFlowHistoryInternal();

        return $this->respond([
            'total_balance_base' => $totalBalance,
            'breakdown' => $breakdown,
            'history' => $history
        ]);
    }

    private function getCashFlowHistoryInternal()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('cash_movements');
        $builder->select("DATE_FORMAT(movement_date, '%Y-%m') as month, type, SUM(amount) as total");
        $builder->where('movement_date >=', date('Y-m-01', strtotime('-5 months')));
        $builder->groupBy('month, type');
        $builder->orderBy('month', 'ASC');
        $query = $builder->get();
        $results = $query->getResultArray();

        // Format for Chart: [{ name: 'Jan', inflows: 1000, outflows: 500 }, ...]
        $chartData = [];
        foreach ($results as $row) {
            $month = date('M', strtotime($row['month'] . '-01'));
            if (!isset($chartData[$month])) {
                $chartData[$month] = ['name' => $month, 'inflows' => 0, 'outflows' => 0];
            }
            if ($row['type'] === 'Inflow') {
                $chartData[$month]['inflows'] = (float)$row['total'];
            } else {
                $chartData[$month]['outflows'] = (float)$row['total'];
            }
        }

        return array_values($chartData);
    }

    public function seedTreasuryData()
    {
        $db = \Config\Database::connect();
        
        // 1. Seed Bank Accounts
        $accounts = [
            [
                'name' => 'Primary Operating',
                'bank_name' => 'Chase Bank',
                'account_number' => '**** 1234',
                'currency' => 'USD',
                'opening_balance' => 500000,
                'current_balance' => 750000,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Payroll Account',
                'bank_name' => 'Wells Fargo',
                'account_number' => '**** 5678',
                'currency' => 'USD',
                'opening_balance' => 100000,
                'current_balance' => 150000,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'name' => 'Reserve Fund',
                'bank_name' => 'Silicon Valley Bank',
                'account_number' => '**** 9012',
                'currency' => 'USD',
                'opening_balance' => 1000000,
                'current_balance' => 1200000,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];

        // Check if accounts exist to avoid dupes on re-run (simple check)
        if ($this->bankAccountModel->countAllResults() === 0) {
            $this->bankAccountModel->insertBatch($accounts);
        }

        // 2. Seed Cash Movements (History)
        // Generate random movements for the last 6 months
        if ($this->cashMovementModel->countAllResults() === 0) {
            $movements = [];
            $accountIds = $this->bankAccountModel->findColumn('id');
            
            for ($i = 0; $i < 50; $i++) {
                $type = rand(0, 1) ? 'Inflow' : 'Outflow';
                $movements[] = [
                    'bank_account_id' => $accountIds[array_rand($accountIds)],
                    'movement_date' => date('Y-m-d', strtotime('-' . rand(0, 180) . ' days')),
                    'type' => $type,
                    'category' => $type === 'Inflow' ? 'CustomerReceipt' : 'VendorPayment',
                    'amount' => rand(1000, 50000),
                    'description' => 'Seeded Transaction #' . $i
                ];
            }
            $builder = $db->table('cash_movements');
            foreach ($movements as $mov) {
                // Manually add created_at since builder doesn't use timestamps
                $mov['created_at'] = date('Y-m-d H:i:s');
                $builder->insert($mov);
            }
        }

        return $this->respondCreated(['message' => 'Treasury data seeded successfully']);
    }
}
