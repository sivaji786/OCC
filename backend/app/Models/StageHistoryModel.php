<?php

namespace App\Models;

use CodeIgniter\Model;

class StageHistoryModel extends Model
{
    protected $table            = 'stage_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'opportunity_id', 'stage_name', 
        'entered_at', 'exited_at', 
        'changed_by', 'comment'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false; 
    protected $dateFormat    = 'datetime';
    // 'entered_at' and 'exited_at' are specific, so not using helper default created_at
    protected $createdField  = '';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;
}
