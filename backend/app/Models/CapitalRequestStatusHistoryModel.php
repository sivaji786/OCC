<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalRequestStatusHistoryModel extends Model
{
    protected $table            = 'capital_request_status_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'capital_request_id', 'from_status', 'to_status', 
        'changed_by', 'comments', 'metadata', 'created_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    // Validation
    protected $validationRules      = [
        'capital_request_id' => 'required|integer',
        'to_status'          => 'required',
        'changed_by'         => 'required|integer',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Get status history for a capital request
     */
    public function getHistory($capitalRequestId)
    {
        return $this->select('capital_request_status_history.*, CONCAT(users.first_name, " ", users.last_name) as changed_by_name')
            ->join('users', 'users.id = capital_request_status_history.changed_by', 'left')
            ->where('capital_request_id', $capitalRequestId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}
