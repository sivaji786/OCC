<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerModel extends Model
{
    protected $table            = 'partners';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'partner_code', 'name', 'type', 'industry', 'geography_focus', 'contact_person', 
        'email', 'phone', 'tier', 'relationship_status', 'credit_rating', 
        'risk_score', 'performance_score'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules      = [
        'partner_code' => 'required|is_unique[partners.partner_code,id,{id}]',
        'name'         => 'required',
        'type'         => 'required',
        'email'        => 'permit_empty|valid_email',
    ];
}
