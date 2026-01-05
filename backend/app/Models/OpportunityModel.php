<?php

namespace App\Models;

use CodeIgniter\Model;

class OpportunityModel extends Model
{
    protected $table            = 'opportunities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'client_name', 'segment', 'origin_source', 'estimated_value',
        'currency_id', 'expected_start_date', 'owner_id', 'current_stage',
        'base_win_probability', 'computed_win_probability'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required',
        'client_name' => 'required',
        'currency_id' => 'required',
    ];
}
