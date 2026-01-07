<?php

namespace App\Services;

use App\Models\JournalModel;
use App\Models\JournalLineModel;
use App\Models\InvoiceModel;
use App\Models\ExpenseModel;
use App\Models\DepreciationEntryModel;
use App\Models\OverheadAllocationModel;
use App\Models\AccountModel;

class JournalAutomationService
{
    protected $journalModel;
    protected $journalLineModel;
    protected $accountModel;

    public function __construct()
    {
        $this->journalModel = new JournalModel();
        $this->journalLineModel = new JournalLineModel();
        $this->accountModel = new AccountModel();
    }

    /**
     * Create journal entry from invoice posting
     * 
     * @param int $invoiceId
     * @return array|false Journal data or false on failure
     */
    public function createJournalFromInvoice($invoiceId)
    {
        $invoiceModel = new InvoiceModel();
        $invoice = $invoiceModel->find($invoiceId);

        if (!$invoice) {
            return false;
        }

        // Get GL accounts from configuration or defaults
        $revenueAccount = $this->getAccountByCode('4000'); // Revenue
        $arAccount = $this->getAccountByCode('1200'); // Accounts Receivable

        if (!$revenueAccount || !$arAccount) {
            log_message('error', 'GL accounts not configured for invoice journal automation');
            return false;
        }

        // Create journal header
        $journalData = [
            'journal_number' => $this->generateJournalNumber('INV'),
            'date' => $invoice['issue_date'],
            'description' => "Invoice #{$invoice['invoice_number']} - Customer Revenue",
            'source_module' => 'Revenue',
            'reference_id' => $invoiceId,
            'created_by' => $invoice['created_by'] ?? 1,
            'status' => 'Draft'
        ];

        $journalId = $this->journalModel->insert($journalData);

        if (!$journalId) {
            return false;
        }

        // Create journal lines
        $lines = [
            // Debit AR
            [
                'journal_id' => $journalId,
                'account_id' => $arAccount['id'],
                'debit_amount' => $invoice['amount'],
                'credit_amount' => 0,
                'description' => "AR - Invoice #{$invoice['invoice_number']}",
                'customer_id' => $invoice['customer_id']
            ],
            // Credit Revenue
            [
                'journal_id' => $journalId,
                'account_id' => $revenueAccount['id'],
                'debit_amount' => 0,
                'credit_amount' => $invoice['amount'],
                'description' => "Revenue - Invoice #{$invoice['invoice_number']}",
                'customer_id' => $invoice['customer_id']
            ]
        ];

        foreach ($lines as $line) {
            $this->journalLineModel->insert($line);
        }

        // Auto-post the journal
        $this->postJournal($journalId);

        return [
            'journal_id' => $journalId,
            'journal_number' => $journalData['journal_number'],
            'status' => 'Posted'
        ];
    }

    /**
     * Create journal entry from expense approval
     * 
     * @param int $expenseId
     * @return array|false Journal data or false on failure
     */
    public function createJournalFromExpense($expenseId)
    {
        $expenseModel = new ExpenseModel();
        $expense = $expenseModel->find($expenseId);

        if (!$expense) {
            return false;
        }

        // Get GL accounts based on expense category
        $expenseAccount = $this->getExpenseAccountByCategory($expense['category']);
        $apAccount = $this->getAccountByCode('2000'); // Accounts Payable

        if (!$expenseAccount || !$apAccount) {
            log_message('error', 'GL accounts not configured for expense journal automation');
            return false;
        }

        // Create journal header
        $journalData = [
            'journal_number' => $this->generateJournalNumber('EXP'),
            'date' => $expense['incurred_date'],
            'description' => "Expense - {$expense['category']} - {$expense['description']}",
            'source_module' => 'Cost',
            'reference_id' => $expenseId,
            'created_by' => $expense['created_by'] ?? 1,
            'status' => 'Draft'
        ];

        $journalId = $this->journalModel->insert($journalData);

        if (!$journalId) {
            return false;
        }

        // Create journal lines
        $lines = [
            // Debit Expense
            [
                'journal_id' => $journalId,
                'account_id' => $expenseAccount['id'],
                'debit_amount' => $expense['amount'],
                'credit_amount' => 0,
                'description' => "Expense - {$expense['category']}",
                'cost_center_id' => $expense['cost_center_id'],
                'vendor_id' => $expense['vendor_id'],
                'project_id' => $expense['project_id']
            ],
            // Credit AP
            [
                'journal_id' => $journalId,
                'account_id' => $apAccount['id'],
                'debit_amount' => 0,
                'credit_amount' => $expense['amount'],
                'description' => "AP - {$expense['category']}",
                'vendor_id' => $expense['vendor_id']
            ]
        ];

        foreach ($lines as $line) {
            $this->journalLineModel->insert($line);
        }

        // Auto-post the journal
        $this->postJournal($journalId);

        return [
            'journal_id' => $journalId,
            'journal_number' => $journalData['journal_number'],
            'status' => 'Posted'
        ];
    }

    /**
     * Create journal entry from depreciation
     * 
     * @param int $assetId
     * @param string $period Period in YYYY-MM format
     * @param float $depreciationAmount
     * @return array|false Journal data or false on failure
     */
    public function createJournalFromDepreciation($assetId, $period, $depreciationAmount)
    {
        // Get GL accounts
        $depExpenseAccount = $this->getAccountByCode('6500'); // Depreciation Expense
        $accumDepAccount = $this->getAccountByCode('1500'); // Accumulated Depreciation

        if (!$depExpenseAccount || !$accumDepAccount) {
            log_message('error', 'GL accounts not configured for depreciation journal automation');
            return false;
        }

        // Create journal header
        $journalData = [
            'journal_number' => $this->generateJournalNumber('DEP'),
            'date' => date('Y-m-t', strtotime($period . '-01')), // Last day of month
            'description' => "Depreciation for period {$period} - Asset ID {$assetId}",
            'source_module' => 'Assets',
            'reference_id' => $assetId,
            'created_by' => 1, // System user
            'status' => 'Draft'
        ];

        $journalId = $this->journalModel->insert($journalData);

        if (!$journalId) {
            return false;
        }

        // Create journal lines
        $lines = [
            // Debit Depreciation Expense
            [
                'journal_id' => $journalId,
                'account_id' => $depExpenseAccount['id'],
                'debit_amount' => $depreciationAmount,
                'credit_amount' => 0,
                'description' => "Depreciation Expense - Asset {$assetId}"
            ],
            // Credit Accumulated Depreciation
            [
                'journal_id' => $journalId,
                'account_id' => $accumDepAccount['id'],
                'debit_amount' => 0,
                'credit_amount' => $depreciationAmount,
                'description' => "Accumulated Depreciation - Asset {$assetId}"
            ]
        ];

        foreach ($lines as $line) {
            $this->journalLineModel->insert($line);
        }

        // Auto-post the journal
        $this->postJournal($journalId);

        return [
            'journal_id' => $journalId,
            'journal_number' => $journalData['journal_number'],
            'status' => 'Posted'
        ];
    }

    /**
     * Create journal entry from overhead allocation
     * 
     * @param int $allocationId
     * @return array|false Journal data or false on failure
     */
    public function createJournalFromOverheadAllocation($allocationId)
    {
        $allocationModel = new OverheadAllocationModel();
        $allocation = $allocationModel->find($allocationId);

        if (!$allocation) {
            return false;
        }

        // Get source and target accounts
        $sourceAccount = $this->getAccountByCode('6000'); // Overhead expense
        $targetAccount = $this->getAccountByCode('5000'); // Project/Cost center expense

        if (!$sourceAccount || !$targetAccount) {
            log_message('error', 'GL accounts not configured for overhead allocation journal automation');
            return false;
        }

        // Create journal header
        $journalData = [
            'journal_number' => $this->generateJournalNumber('OVH'),
            'date' => date('Y-m-t', strtotime($allocation['period'] . '-01')),
            'description' => "Overhead Allocation - {$allocation['period']}",
            'source_module' => 'Cost',
            'reference_id' => $allocationId,
            'created_by' => 1,
            'status' => 'Draft'
        ];

        $journalId = $this->journalModel->insert($journalData);

        if (!$journalId) {
            return false;
        }

        // Create journal lines
        $lines = [
            // Debit target (project/cost center)
            [
                'journal_id' => $journalId,
                'account_id' => $targetAccount['id'],
                'debit_amount' => $allocation['amount'],
                'credit_amount' => 0,
                'description' => "Overhead Allocation",
                'project_id' => $allocation['target_project_id'],
                'cost_center_id' => $allocation['target_cost_center_id']
            ],
            // Credit source overhead
            [
                'journal_id' => $journalId,
                'account_id' => $sourceAccount['id'],
                'debit_amount' => 0,
                'credit_amount' => $allocation['amount'],
                'description' => "Overhead Allocation",
                'cost_center_id' => $allocation['source_cost_center_id']
            ]
        ];

        foreach ($lines as $line) {
            $this->journalLineModel->insert($line);
        }

        // Auto-post the journal
        $this->postJournal($journalId);

        return [
            'journal_id' => $journalId,
            'journal_number' => $journalData['journal_number'],
            'status' => 'Posted'
        ];
    }

    /**
     * Reverse a journal entry
     * 
     * @param int $journalId
     * @param string $reason
     * @return array|false Reversal journal data or false on failure
     */
    public function reverseJournal($journalId, $reason = 'Reversal')
    {
        $journal = $this->journalModel->find($journalId);

        if (!$journal || $journal['status'] !== 'Posted') {
            return false;
        }

        // Get original journal lines
        $originalLines = $this->journalLineModel->where('journal_id', $journalId)->findAll();

        // Create reversal journal header
        $reversalData = [
            'journal_number' => $this->generateJournalNumber('REV'),
            'date' => date('Y-m-d'),
            'description' => "REVERSAL: {$journal['description']} - {$reason}",
            'source_module' => $journal['source_module'],
            'reference_id' => $journal['reference_id'],
            'created_by' => 1,
            'status' => 'Draft'
        ];

        $reversalJournalId = $this->journalModel->insert($reversalData);

        if (!$reversalJournalId) {
            return false;
        }

        // Create reversal lines (swap debit/credit)
        foreach ($originalLines as $line) {
            $reversalLine = [
                'journal_id' => $reversalJournalId,
                'account_id' => $line['account_id'],
                'debit_amount' => $line['credit_amount'], // Swap
                'credit_amount' => $line['debit_amount'], // Swap
                'description' => "REVERSAL: {$line['description']}",
                'project_id' => $line['project_id'],
                'cost_center_id' => $line['cost_center_id'],
                'vendor_id' => $line['vendor_id'],
                'customer_id' => $line['customer_id']
            ];

            $this->journalLineModel->insert($reversalLine);
        }

        // Auto-post the reversal
        $this->postJournal($reversalJournalId);

        // Mark original journal as reversed
        $this->journalModel->update($journalId, ['status' => 'Reversed']);

        return [
            'journal_id' => $reversalJournalId,
            'journal_number' => $reversalData['journal_number'],
            'status' => 'Posted',
            'original_journal_id' => $journalId
        ];
    }

    /**
     * Preview journal impact before posting
     * 
     * @param string $sourceType (invoice, expense, depreciation, overhead)
     * @param int $sourceId
     * @return array|false Preview data or false on failure
     */
    public function previewJournalImpact($sourceType, $sourceId)
    {
        $preview = [
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'lines' => [],
            'total_debit' => 0,
            'total_credit' => 0,
            'balanced' => false
        ];

        // Generate preview based on source type (without saving)
        switch ($sourceType) {
            case 'invoice':
                $invoiceModel = new InvoiceModel();
                $invoice = $invoiceModel->find($sourceId);
                if ($invoice) {
                    $preview['lines'][] = [
                        'account' => 'Accounts Receivable',
                        'debit' => $invoice['amount'],
                        'credit' => 0
                    ];
                    $preview['lines'][] = [
                        'account' => 'Revenue',
                        'debit' => 0,
                        'credit' => $invoice['amount']
                    ];
                    $preview['total_debit'] = $invoice['amount'];
                    $preview['total_credit'] = $invoice['amount'];
                }
                break;

            case 'expense':
                $expenseModel = new ExpenseModel();
                $expense = $expenseModel->find($sourceId);
                if ($expense) {
                    $preview['lines'][] = [
                        'account' => 'Expense - ' . $expense['category'],
                        'debit' => $expense['amount'],
                        'credit' => 0
                    ];
                    $preview['lines'][] = [
                        'account' => 'Accounts Payable',
                        'debit' => 0,
                        'credit' => $expense['amount']
                    ];
                    $preview['total_debit'] = $expense['amount'];
                    $preview['total_credit'] = $expense['amount'];
                }
                break;
        }

        $preview['balanced'] = ($preview['total_debit'] == $preview['total_credit']);

        return $preview;
    }

    /**
     * Post a journal (change status to Posted)
     * 
     * @param int $journalId
     * @return bool
     */
    protected function postJournal($journalId)
    {
        return $this->journalModel->update($journalId, [
            'status' => 'Posted',
            'approved_by' => 1, // System auto-approval
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get account by code
     * 
     * @param string $code
     * @return array|null
     */
    protected function getAccountByCode($code)
    {
        return $this->accountModel->where('code', $code)->first();
    }

    /**
     * Get expense account based on category
     * 
     * @param string $category
     * @return array|null
     */
    protected function getExpenseAccountByCategory($category)
    {
        // Map expense categories to GL account codes
        $categoryMap = [
            'Salary' => '6100',
            'Benefit' => '6200',
            'VendorPayment' => '6300',
            'Maintenance' => '6400',
            'Depreciation' => '6500',
            'OtherOpEx' => '6900'
        ];

        $accountCode = $categoryMap[$category] ?? '6900'; // Default to Other OpEx

        return $this->getAccountByCode($accountCode);
    }

    /**
     * Generate unique journal number
     * 
     * @param string $prefix
     * @return string
     */
    protected function generateJournalNumber($prefix)
    {
        $year = date('Y');
        $month = date('m');
        
        // Get count of journals this month with this prefix
        $count = $this->journalModel
            ->like('journal_number', "{$prefix}-{$year}{$month}", 'after')
            ->countAllResults();

        $sequence = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}{$month}-{$sequence}";
    }
}
