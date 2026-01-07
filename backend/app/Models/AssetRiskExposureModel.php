<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetRiskExposureModel extends Model
{
    protected $table            = 'asset_risk_exposures';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'portfolio_id', 'risk_category', 'exposure_amount', 
        'exposure_percentage', 'mitigation_strategy'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules    = [
        'portfolio_id'         => 'required|integer',
        'risk_category'        => 'required|max_length[100]',
        'exposure_amount'      => 'required|numeric',
        'exposure_percentage'  => 'required|numeric',
    ];
}
