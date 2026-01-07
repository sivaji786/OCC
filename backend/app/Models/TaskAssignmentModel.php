<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskAssignmentModel extends Model
{
    protected $table            = 'task_assignments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'task_id', 'user_id', 'role', 'allocation_pct', 'start_date', 'end_date'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'task_id'       => 'required|integer',
        'user_id'       => 'required|integer',
        'allocation_pct'=> 'required|integer|less_than_equal_to[100]',
    ];
}
