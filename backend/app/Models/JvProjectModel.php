<?php

namespace App\Models;

use CodeIgniter\Model;

class JvProjectModel extends Model
{
    protected $table            = 'jv_projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'project_id', 'partner_id', 'jv_type', 'ownership_pct', 
        'governance_structure', 'reporting_frequency', 'board_seats'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'partner_id' => 'required|integer',
        'jv_type' => 'required',
        'ownership_pct' => 'required|numeric'
    ];
}
