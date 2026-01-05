<?php

namespace App\Models;

use CodeIgniter\Model;

class ResourceAllocationModel extends Model
{
    protected $table = 'resource_allocations';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'resource_id',
        'project_id',
        'allocation_percentage',
        'start_date',
        'end_date',
        'role_in_project'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation
    protected $validationRules = [
        'resource_id' => 'required|integer',
        'project_id' => 'required|integer',
        'allocation_percentage' => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[100]',
        'start_date' => 'required|valid_date',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
}
