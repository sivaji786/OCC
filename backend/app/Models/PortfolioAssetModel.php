<?php

namespace App\Models;

use CodeIgniter\Model;

class PortfolioAssetModel extends Model
{
    protected $table            = 'portfolio_assets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'portfolio_id', 'asset_type', 'related_asset_id', 
        'external_symbol', 'name', 'quantity', 'acquisition_price', 
        'acquisition_date', 'current_value', 'weight_percentage'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'portfolio_id'    => 'required|integer',
        'asset_type'      => 'required|in_list[Equity,Bond,RealEstate,Cash,Alternative,Fund]',
        'name'            => 'required|max_length[255]',
        'quantity'        => 'required|numeric',
        'acquisition_price' => 'required|numeric',
        'current_value'   => 'required|numeric',
    ];
}
