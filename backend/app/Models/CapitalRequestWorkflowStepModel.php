<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalRequestWorkflowStepModel extends Model
{
    protected $table            = 'capital_request_workflow_steps';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'capital_request_id', 'step_name', 'assigned_to', 
        'started_at', 'completed_at', 'status', 'comments'
    ];

    // Dates
    protected $useTimestamps = false; // Manually managing started_at/completed_at

    // Validation
    protected $validationRules      = [
        'capital_request_id' => 'required|integer',
        'step_name'          => 'required',
        'status'             => 'required',
    ];
}
