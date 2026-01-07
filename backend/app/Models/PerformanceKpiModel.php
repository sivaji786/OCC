<?php

namespace App\Models;

use CodeIgniter\Model;

class PerformanceKpiModel extends Model
{
    protected $table            = 'performance_kpis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'department_id', 'kpi_code', 'name', 'target_value', 'threshold_value',
        'actual_value', 'period', 'status', 'trend'
    ];
    protected $useTimestamps = true;
}
