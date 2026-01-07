<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetPerformanceRecordModel extends Model
{
    protected $table            = 'asset_performance_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'asset_id', 'period_start', 'period_end', 
        'metric_name', 'metric_value', 'unit'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules    = [
        'asset_id'     => 'required|integer',
        'metric_name'  => 'required|max_length[100]',
        'metric_value' => 'required|numeric',
    ];
}
