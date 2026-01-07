<?php

namespace App\Models;

use CodeIgniter\Model;

class DepreciationEntryModel extends Model
{
    protected $table            = 'depreciation_entries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'schedule_id', 'period_start', 'period_end', 
        'depreciation_amount', 'accumulated_depreciation', 
        'book_value'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules    = [
        'schedule_id' => 'required|integer',
        'depreciation_amount' => 'required|numeric',
    ];
}
