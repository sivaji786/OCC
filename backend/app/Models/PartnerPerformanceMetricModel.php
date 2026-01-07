<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerPerformanceMetricModel extends Model
{
    protected $table            = 'partner_performance_metrics';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'period', 'metric_type', 'target_value', 'actual_value', 'score', 'comments'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'period' => 'required',
        'metric_type' => 'required',
        'score' => 'required|numeric'
    ];
}
