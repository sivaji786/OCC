<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectRiskModel extends Model
{
    protected $table = 'project_risks';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'project_id',
        'title',
        'description',
        'risk_type',
        'severity',
        'status',
        'mitigation_plan',
        'owner',
        'identified_date'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'title' => 'required|max_length[255]',
        'risk_type' => 'required|in_list[Risk,Issue]',
        'severity' => 'required|in_list[Low,Medium,High,Critical]',
        'status' => 'required|in_list[Open,Mitigated,Closed]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
