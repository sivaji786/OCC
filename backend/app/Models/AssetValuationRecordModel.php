<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetValuationRecordModel extends Model
{
    protected $table            = 'asset_valuation_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'portfolio_asset_id', 'valuation_date', 'valuation_amount', 
        'method', 'valuer'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules    = [
        'portfolio_asset_id' => 'required|integer',
        'valuation_date'     => 'required|valid_date',
        'valuation_amount'   => 'required|numeric',
        'method'             => 'required|in_list[Market,DCF,BookValue,Appraisal]',
    ];
}
