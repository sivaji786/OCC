<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskModel extends Model
{
    protected $table            = 'project_tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'wbs_id', 'task_code', 'name', 'description', 'priority',
        'assigned_to_user_id', 'assigned_team_id',
        'planned_start', 'planned_end', 'actual_start', 'actual_end',
        'planned_hours', 'actual_hours', 'remaining_hours',
        'status', 'completion_pct', 'dependencies'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'wbs_id'    => 'required|integer',
        'name'      => 'required|max_length[255]',
        'status'    => 'in_list[NotStarted,InProgress,Review,Completed,Blocked]',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
