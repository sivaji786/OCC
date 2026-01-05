<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectMilestoneModel extends Model
{
    protected $table = 'project_milestones';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'project_id',
        'name',
        'description',
        'due_date',
        'status',
        'completion_percentage'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'name' => 'required|max_length[255]',
        'due_date' => 'required|valid_date',
        'status' => 'required|in_list[Not Started,In Progress,Completed,Delayed]',
        'completion_percentage' => 'permit_empty|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
