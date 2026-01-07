<?php

namespace App\Models;

use CodeIgniter\Model;

class OverheadAllocationModel extends Model
{
    protected $table            = 'overhead_allocations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'period',
        'source_cost_center_id',
        'target_project_id',
        'target_cost_center_id',
        'allocation_basis',
        'allocation_percentage',
        'amount',
        'linked_journal_id'
    ];

    protected $useTimestamps = false;
    protected $validationRules = [
        'period' => 'required|max_length[7]',
        'source_cost_center_id' => 'required|integer',
        'amount' => 'required|numeric'
    ];
}
