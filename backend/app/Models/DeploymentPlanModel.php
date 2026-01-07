<?php

namespace App\Models;

use CodeIgniter\Model;

class DeploymentPlanModel extends Model
{
    protected $table            = 'deployment_plans';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'investment_opportunity_id', 'capital_pool_id', 
        'planned_deployment_amount', 'planned_deployment_date', 
        'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'investment_opportunity_id' => 'required|integer',
        'capital_pool_id'           => 'required|integer',
        'planned_deployment_amount' => 'required|numeric',
        'planned_deployment_date'   => 'required|valid_date',
        'status'                    => 'required|in_list[Planned,Approved,Deployed,Cancelled]',
    ];
}
