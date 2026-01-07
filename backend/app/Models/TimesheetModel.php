<?php

namespace App\Models;

use CodeIgniter\Model;

class TimesheetModel extends Model
{
    protected $table            = 'timesheets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'task_id', 'date', 'hours_logged', 'description',
        'approved', 'approved_by', 'approved_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'user_id'       => 'required|integer',
        'task_id'       => 'required|integer',
        'date'          => 'required|valid_date',
        'hours_logged'  => 'required|decimal|greater_than[0]',
    ];
}
