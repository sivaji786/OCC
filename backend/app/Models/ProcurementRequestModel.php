<?php

namespace App\Models;

use CodeIgniter\Model;

class ProcurementRequestModel extends Model
{
    protected $table            = 'procurement_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'requester_id', 'vendor_id', 'description', 'estimated_amount',
        'status', 'linked_project_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'requester_id'     => 'required',
        'description'      => 'required',
        'estimated_amount' => 'required|numeric',
    ];
}
