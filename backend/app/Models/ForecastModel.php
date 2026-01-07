<?php

namespace App\Models;

use CodeIgniter\Model;

class ForecastModel extends Model
{
    protected $table            = 'forecasts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'type', 'horizon', 'start_period', 'end_period', 
        'base_budget_id', 'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required',
    ];
}
