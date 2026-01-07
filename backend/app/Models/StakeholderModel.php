<?php

namespace App\Models;

use CodeIgniter\Model;

class StakeholderModel extends Model
{
    protected $table            = 'stakeholders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'email', 'phone', 'stakeholder_type', 'organization', 'project_id', 'investment_id',
        'power_score', 'interest_score', 'influence_score', 'priority', 'concerns', 'expectations', 'engagement_plan'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'name' => 'required',
        'stakeholder_type' => 'required'
    ];
}
