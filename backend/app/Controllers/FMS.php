<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AccountModel;
use App\Models\JournalModel;
use App\Models\JournalLineModel;

class FMS extends ResourceController
{
    protected $accountModel;
    protected $journalModel;
    protected $journalLineModel;

    public function __construct()
    {
        $this->accountModel = new AccountModel();
        $this->journalModel = new JournalModel();
        $this->journalLineModel = new JournalLineModel();
    }

    // --- Chart of Accounts ---

    public function getAccounts()
    {
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;
        $search = $this->request->getVar('search');
        $sortBy = $this->request->getVar('sort_by') ?? 'code';
        $sortOrder = $this->request->getVar('sort_order') ?? 'ASC';

        $model = $this->accountModel;

        if ($search) {
            $model->groupStart()
                ->like('code', $search)
                ->orLike('name', $search)
                ->orLike('type', $search)
                ->groupEnd();
        }

        $model->orderBy($sortBy, $sortOrder);
        
        $data = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;

        return $this->respond([
            'data' => $data,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total_records' => $pager->getTotal('default'),
                'total_pages' => $pager->getPageCount('default')
            ]
        ]);
    }

    public function createAccount()
    {
        $data = $this->request->getJSON(true);
        if ($this->accountModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->accountModel->errors());
    }

    public function updateAccount($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->accountModel->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->failValidationErrors($this->accountModel->errors());
    }

    public function deleteAccount($id = null)
    {
        // Check if account has journal lines
        $lines = $this->journalLineModel->where('account_id', $id)->first();
        if ($lines) {
            return $this->fail("Cannot delete account with existing journal entries.");
        }
        if ($this->accountModel->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }
        return $this->failNotFound('Account not found');
    }

    // --- Journals ---

    public function getJournals()
    {
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;
        $search = $this->request->getVar('search');
        $sortBy = $this->request->getVar('sort_by') ?? 'date';
        $sortOrder = $this->request->getVar('sort_order') ?? 'DESC';

        $model = $this->journalModel;

        if ($search) {
            $model->groupStart()
                ->like('journal_number', $search)
                ->orLike('description', $search)
                ->orLike('reference', $search)
                ->groupEnd();
        }

        $model->orderBy($sortBy, $sortOrder);

        $data = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;

        return $this->respond([
            'data' => $data,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total_records' => $pager->getTotal('default'),
                'total_pages' => $pager->getPageCount('default')
            ]
        ]);
    }

    public function createJournal()
    {
        $json = $this->request->getJSON(true);
        // Expecting { journal: { ... }, lines: [ { ... }, ... ] }
        
        $journalData = $json['journal'] ?? $json; // Handle flat or nested
        $linesData = $json['lines'] ?? [];

        // Transaction
        $db = \Config\Database::connect();
        $db->transStart();

        $journalId = $this->journalModel->insert($journalData);
        if (!$journalId) {
            return $this->failValidationErrors($this->journalModel->errors());
        }

        foreach ($linesData as $line) {
            $line['journal_id'] = $journalId;
            $this->journalLineModel->insert($line);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to create journal entry.');
        }

        return $this->respondCreated(['id' => $journalId, 'message' => 'Journal created successfully']);
    }

    public function postJournal($id = null)
    {
        // "Posting" locks the journal and updates GL balances (conceptually)
        // For now, just change status to Posted.
        // In a real system, we'd update a 'balances' table or ensure Lines sum to 0.

        // Verify Balance
        $lines = $this->journalLineModel->where('journal_id', $id)->findAll();
        $debit = 0;
        $credit = 0;
        foreach ($lines as $line) {
            $debit += $line['debit_amount'];
            $credit += $line['credit_amount'];
        }

        if (abs($debit - $credit) > 0.01) { // Floating point tolerance
            return $this->fail("Journal is not balanced. Debit: $debit, Credit: $credit");
        }

        if ($this->journalModel->update($id, ['status' => 'Posted'])) {
            return $this->respond(['id' => $id, 'status' => 'Posted']);
        }
        return $this->fail('Failed to post journal');
    }
}
