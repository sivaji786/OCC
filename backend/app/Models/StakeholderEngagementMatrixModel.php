<?php

namespace App\Models;

use CodeIgniter\Model;

class StakeholderEngagementMatrixModel extends Model
{
    protected $table            = 'stakeholder_engagement_matrix';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'project_id', 'period', 'power_interest_chart_data'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'period' => 'required'
    ];
}
