<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentOpportunityStageHistoryModel extends Model
{
    protected $table            = 'investment_opportunity_stage_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'investment_opportunity_id', 'stage_name', 
        'entered_at', 'exited_at', 'notes'
    ];

    protected $useTimestamps = false; // Manually managed entered_at/exited_at

    protected $validationRules    = [
        'investment_opportunity_id' => 'required|integer',
        'stage_name'                => 'required|max_length[50]',
        'entered_at'                => 'required',
    ];
}
