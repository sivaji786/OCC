<?php

namespace App\Models;

use CodeIgniter\Model;

class DepreciationScheduleModel extends Model
{
    protected $table            = 'depreciation_schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'asset_id', 'method', 'useful_life_years', 
        'salvage_value', 'start_date', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'asset_id'           => 'required|integer',
        'method'             => 'required|in_list[StraightLine,DecliningBalance,SumOfDigits]',
        'useful_life_years'  => 'required|integer',
        'start_date'         => 'required|valid_date',
    ];
}
