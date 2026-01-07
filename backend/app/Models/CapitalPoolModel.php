<?php

namespace App\Models;

use CodeIgniter\Model;

class CapitalPoolModel extends Model
{
    protected $table            = 'capital_pools';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'description', 'source_type', 'currency', 
        'committed_amount', 'available_amount', 
        'start_date', 'end_date', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'name'             => 'required|max_length[255]',
        'source_type'      => 'required|in_list[InternalCash,ExternalInjection,Fund,CreditLine,Other]',
        'committed_amount' => 'required|numeric',
        'currency'         => 'required|max_length[3]',
    ];
}
