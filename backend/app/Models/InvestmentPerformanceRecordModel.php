<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentPerformanceRecordModel extends Model
{
    protected $table            = 'investment_performance_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'capital_request_id', 'investment_id', 'period_date',
        'invested_amount', 'realized_return', 'unrealized_gain_loss',
        'roi_percentage', 'notes', 'created_at', 'updated_at'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'period_date' => 'required',
        'invested_amount' => 'required|numeric',
    ];
}
