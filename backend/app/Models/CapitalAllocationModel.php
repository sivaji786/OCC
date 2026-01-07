<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalAllocationModel extends Model
{
    protected $table            = 'capital_allocations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'capital_request_id', 'approved_amount', 'capex_amount', 'opex_amount',
        'allocated_from_pool_id', 'allocation_date', 'status', 'created_at', 'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'capital_request_id' => 'required|integer',
        'approved_amount'    => 'required|numeric',
    ];
}
