<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalPoolMovementModel extends Model
{
    protected $table            = 'capital_pool_movements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pool_id', 'movement_date', 'type', 'amount', 
        'description', 'related_capital_request_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = ''; // No updated_at for movements usually

    protected $validationRules    = [
        'pool_id'       => 'required|integer',
        'movement_date' => 'required|valid_date',
        'type'          => 'required|in_list[Injection,Deployment,Return,Adjustment]',
        'amount'        => 'required|numeric',
    ];
}
