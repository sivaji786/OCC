<?php

namespace App\Models;

use CodeIgniter\Model;

class ContractModel extends Model
{
    protected $table            = 'contracts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'contract_number', 'customer_id', 'project_id', 'contract_type', 
        'start_date', 'end_date', 'total_value', 'currency', 'status', 
        'technical_summary', 'commercial_summary', 'legal_summary'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'contract_number' => 'required|is_unique[contracts.contract_number,id,{id}]',
        'customer_id'     => 'required',
        'start_date'      => 'required|valid_date',
    ];
}
