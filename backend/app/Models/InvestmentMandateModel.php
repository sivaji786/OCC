<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentMandateModel extends Model
{
    protected $table            = 'investment_mandates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'pool_id', 'name', 'description', 'sector_focus', 
        'min_ticket_size', 'max_ticket_size', 'risk_profile', 
        'geographic_focus', 'return_target', 'horizon'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'name'            => 'required|max_length[255]',
        'risk_profile'    => 'required|in_list[Conservative,Balanced,Aggressive]',
        'horizon'         => 'required|in_list[Short,Mid,Long]',
    ];
}
