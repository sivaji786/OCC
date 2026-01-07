<?php

namespace App\Models;

use CodeIgniter\Model;

class WbsModel extends Model
{
    protected $table            = 'project_wbs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id', 'parent_wbs_id', 'wbs_code', 'name', 'description', 
        'level', 'sequence', 'planned_start', 'planned_end', 
        'baseline_hours', 'baseline_cost'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'project_id'    => 'required|integer',
        'wbs_code'      => 'required|max_length[50]',
        'name'          => 'required|max_length[255]',
        'level'         => 'required|integer|greater_than[0]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
