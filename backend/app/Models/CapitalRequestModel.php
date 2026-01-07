<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalRequestModel extends Model
{
    protected $table            = 'capital_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'request_number', 'requester_id', 'title', 'description', 
        'related_project_id', 'related_investment_id', 'category', 
        'requested_amount', 'currency', 'rationale', 'status', 'created_at', 'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'request_number' => 'required|is_unique[capital_requests.request_number]',
        'title'          => 'required|min_length[3]|max_length[255]',
        'requested_amount' => 'required|numeric',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Valid status transitions
     */
    protected $allowedTransitions = [
        'Draft' => ['Submitted', 'Cancelled'],
        'Submitted' => ['UnderReview', 'Cancelled'],
        'UnderReview' => ['FinancialAnalysis', 'Rejected', 'Cancelled'],
        'FinancialAnalysis' => ['ApprovalPending', 'UnderReview', 'Rejected'],
        'ApprovalPending' => ['Approved', 'Rejected', 'UnderReview'],
        'Approved' => ['Cancelled'],
        'Rejected' => [],
        'Cancelled' => [],
    ];

    /**
     * Validate if status transition is allowed
     */
    public function isValidTransition($fromStatus, $toStatus)
    {
        if (!isset($this->allowedTransitions[$fromStatus])) {
            return false;
        }
        return in_array($toStatus, $this->allowedTransitions[$fromStatus]);
    }

    /**
     * Get allowed next statuses for current status
     */
    public function getAllowedNextStatuses($currentStatus)
    {
        return $this->allowedTransitions[$currentStatus] ?? [];
    }

    /**
     * Get status display information
     */
    public function getStatusInfo($status)
    {
        $statusInfo = [
            'Draft' => ['label' => 'Draft', 'color' => 'gray', 'description' => 'Request is being prepared'],
            'Submitted' => ['label' => 'Submitted', 'color' => 'blue', 'description' => 'Request has been submitted'],
            'UnderReview' => ['label' => 'Under Review', 'color' => 'yellow', 'description' => 'Request is being reviewed'],
            'FinancialAnalysis' => ['label' => 'Financial Analysis', 'color' => 'purple', 'description' => 'Undergoing financial analysis'],
            'ApprovalPending' => ['label' => 'Approval Pending', 'color' => 'orange', 'description' => 'Waiting for approval'],
            'Approved' => ['label' => 'Approved', 'color' => 'green', 'description' => 'Request has been approved'],
            'Rejected' => ['label' => 'Rejected', 'color' => 'red', 'description' => 'Request has been rejected'],
            'Cancelled' => ['label' => 'Cancelled', 'color' => 'gray', 'description' => 'Request has been cancelled'],
        ];
        return $statusInfo[$status] ?? ['label' => $status, 'color' => 'gray', 'description' => ''];
    }
}
