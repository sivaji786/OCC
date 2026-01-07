<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FinancialSeeder extends Seeder
{
    public function run()
    {
        // 1. Chart of Accounts
        $accounts = [
            ['code' => '1000', 'name' => 'Assets', 'type' => 'Asset', 'parent_account_id' => null],
            ['code' => '1010', 'name' => 'Cash & Bank', 'type' => 'Asset', 'parent_account_id' => null], // Will link ID dynamically
            ['code' => '2000', 'name' => 'Liabilities', 'type' => 'Liability', 'parent_account_id' => null],
            ['code' => '3000', 'name' => 'Equity', 'type' => 'Equity', 'parent_account_id' => null],
            ['code' => '4000', 'name' => 'Revenue', 'type' => 'Revenue', 'parent_account_id' => null],
            ['code' => '4100', 'name' => 'Consulting Services', 'type' => 'Revenue', 'parent_account_id' => null],
            ['code' => '5000', 'name' => 'Expenses', 'type' => 'Expense', 'parent_account_id' => null],
            ['code' => '5100', 'name' => 'Payroll', 'type' => 'Expense', 'parent_account_id' => null],
            ['code' => '5200', 'name' => 'Travel', 'type' => 'Expense', 'parent_account_id' => null],
        ];

        // Basic Insert for Parent Accounts first
        $this->db->table('chart_of_accounts')->emptyTable();
        
        $parents = [];
        foreach ($accounts as $acc) {
            // Very simple seeding, not handling complex hierarchy seeding logic perfectly for this demo
            $this->db->table('chart_of_accounts')->insert($acc);
            $parents[$acc['code']] = $this->db->insertID();
        }
        
        // Update parents if needed (skipped for simplicity in this flat list)

        // 2. Bank Accounts
        $bankAccounts = [
            [
                'name' => 'Main Operating Account',
                'bank_name' => 'Chase Bank',
                'account_number' => '****1234',
                'currency' => 'USD',
                'opening_balance' => 1500000.00,
                'current_balance' => 1450000.00,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Payroll Account',
                'bank_name' => 'Wells Fargo',
                'account_number' => '****5678',
                'currency' => 'USD',
                'opening_balance' => 50000.00,
                'current_balance' => 25000.00,
                'status' => 'Active',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('bank_accounts')->emptyTable();
        $this->db->table('bank_accounts')->insertBatch($bankAccounts);

        // 3. Cost Centers
        $costCenters = [
            ['code' => 'CC-IT', 'name' => 'Information Technology', 'type' => 'Operations', 'status' => 'Active'],
            ['code' => 'CC-HR', 'name' => 'Human Resources', 'type' => 'Overhead', 'status' => 'Active'],
            ['code' => 'CC-ENG', 'name' => 'Engineering', 'type' => 'HumanCapital', 'status' => 'Active'],
        ];
        $this->db->table('cost_centers')->emptyTable();
        $this->db->table('cost_centers')->insertBatch($costCenters);
        $ccEngId = $this->db->insertID(); // Approximate, just getting one ID for usage

        // 4. Budgets
        $budgets = [
            [
                'fiscal_year' => 2026,
                'version_name' => 'Original Board Approved',
                'level' => 'Company',
                'created_by' => 1,
                'status' => 'Approved',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('budgets')->emptyTable();
        $this->db->table('budgets')->insertBatch($budgets);

        // 5. Contracts
        $contracts = [
            [
                'contract_number' => 'CTR-2026-001',
                'customer_id' => 1, // Placeholder
                'contract_type' => 'Fixed',
                'start_date' => '2026-01-01',
                'end_date' => '2026-12-31',
                'total_value' => 500000.00,
                'currency' => 'USD',
                'status' => 'Active',
                'technical_summary' => 'Implementation of Core Banking System',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('contracts')->emptyTable();
        $this->db->table('contracts')->insertBatch($contracts);
        
        // 6. Expenses
        $expenses = [
            [
                'cost_center_id' => $ccEngId,
                'category' => 'Salary',
                'description' => 'January Payroll - Engineering',
                'amount' => 125000.00,
                'currency' => 'USD',
                'incurred_date' => '2026-01-31',
                'status' => 'Posted'
            ],
             [
                'cost_center_id' => $ccEngId,
                'category' => 'Software License',
                'description' => 'AWS Annual Subscription',
                'amount' => 12000.00,
                'currency' => 'USD',
                'incurred_date' => '2026-01-15',
                'status' => 'Approved'
            ]
        ];
        $this->db->table('expenses')->emptyTable();
        $this->db->table('expenses')->insertBatch($expenses);

        // 7. Journals and Journal Lines
        // Need to get IDs for accounts we created.
        $cashId = $parents['1010'] ?? $this->db->table('chart_of_accounts')->where('code', '1010')->get()->getRow()->id;
        $revenueId = $parents['4100'] ?? $this->db->table('chart_of_accounts')->where('code', '4100')->get()->getRow()->id;
        $expenseId = $parents['5100'] ?? $this->db->table('chart_of_accounts')->where('code', '5100')->get()->getRow()->id;

        $journals = [
            [
                'journal_number' => 'JRN-2026-001',
                'date' => '2026-01-10',
                'description' => 'Initial Capital Injection',
                'reference' => 'WIRE-001',
                'total_amount' => 100000.00,
                'status' => 'Posted',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => 1
            ],
            [
                'journal_number' => 'JRN-2026-002',
                'date' => '2026-01-15',
                'description' => 'January Consulting Revenue',
                'reference' => 'INV-001',
                'total_amount' => 5000.00,
                'status' => 'Draft',
                'created_at' => date('Y-m-d H:i:s'),
                'created_by' => 1
            ]
        ];

        $this->db->table('journals')->emptyTable();
        $this->db->table('journal_lines')->emptyTable();

        foreach ($journals as $j) {
            $this->db->table('journals')->insert($j);
            $jid = $this->db->insertID();

            if ($j['journal_number'] === 'JRN-2026-001') {
                // Debit Cash, Credit Equity (using Revenue account as placeholder for Equity if 3000 not explicit, but we have 3000)
                // Let's get Equity ID
                $equityId = $parents['3000'] ?? $this->db->table('chart_of_accounts')->where('code', '3000')->get()->getRow()->id;
                
                $lines = [
                    ['journal_id' => $jid, 'account_id' => $cashId, 'description' => 'Cash Deposit', 'debit_amount' => 100000.00, 'credit_amount' => 0.00],
                    ['journal_id' => $jid, 'account_id' => $equityId, 'description' => 'Owner Equity', 'debit_amount' => 0.00, 'credit_amount' => 100000.00],
                ];
                $this->db->table('journal_lines')->insertBatch($lines);
            } elseif ($j['journal_number'] === 'JRN-2026-002') {
                // Debit Cash, Credit Revenue
                $lines = [
                    ['journal_id' => $jid, 'account_id' => $cashId, 'description' => 'Payment Received', 'debit_amount' => 5000.00, 'credit_amount' => 0.00],
                    ['journal_id' => $jid, 'account_id' => $revenueId, 'description' => 'Consulting Income', 'debit_amount' => 0.00, 'credit_amount' => 5000.00],
                ];
                $this->db->table('journal_lines')->insertBatch($lines);
            }
        }
    }
}
