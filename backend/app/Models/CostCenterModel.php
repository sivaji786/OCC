<?php

namespace App\Models;

use CodeIgniter\Model;

class CostCenterModel extends Model
{
    protected $table            = 'cost_centers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'code', 'name', 'description', 'type', 'department_id', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'code' => 'required|is_unique[cost_centers.code,id,{id}]',
        'name' => 'required',
        'type' => 'required',
    ];
}
