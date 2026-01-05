<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'name', 'description', 'sponsor', 'business_unit_id', 
        'project_type_id', 'sector_id', 'priority', 'start_date', 'end_date',
        'baseline_budget', 'current_budget', 'currency_id', 'status', 'percent_complete'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules      = [
        'code'             => 'required|is_unique[projects.code,id,{id}]',
        'name'             => 'required|min_length[3]',
        'business_unit_id' => 'required',
        'project_type_id'  => 'required',
        'currency_id'      => 'required',
    ];
}
