<?php

namespace App\Models;

use CodeIgniter\Model;

class ProcurementContractModel extends Model
{
    protected $table            = 'procurement_contracts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'contract_number', 'vendor_id', 'type', 'title', 'start_date', 'end_date',
        'min_commitment_amount', 'ceiling_amount', 'status'
    ];
    protected $useTimestamps = true;
    protected $validationRules = [
        'contract_number' => 'required|is_unique[procurement_contracts.contract_number,id,{id}]',
        'vendor_id' => 'required|integer',
    ];
}
