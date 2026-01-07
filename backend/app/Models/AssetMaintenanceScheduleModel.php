<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetMaintenanceScheduleModel extends Model
{
    protected $table            = 'asset_maintenance_schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'asset_id', 'task_name', 'frequency', 
        'next_due_date', 'assigned_to'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'asset_id'   => 'required|integer',
        'task_name'  => 'required|max_length[255]',
        'frequency'  => 'required|in_list[Daily,Weekly,Monthly,Quarterly,Yearly,AdHoc]',
        'next_due_date' => 'required|valid_date',
    ];
}
