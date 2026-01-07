<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnershipAgreementModel extends Model
{
    protected $table            = 'partnership_agreements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'agreement_number', 'type', 'start_date', 'end_date', 
        'total_value', 'currency', 'status', 'revenue_share_pct', 'profit_share_pct', 'governance_terms'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'agreement_number' => 'required|is_unique[partnership_agreements.agreement_number,id,{id}]',
        'type' => 'required',
        'start_date' => 'required|valid_date'
    ];
}
