<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetModel extends Model
{
    protected $table            = 'assets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'asset_code', 'category', 'status', 
        'acquisition_date', 'acquisition_cost', 'currency', 
        'location_id', 'custodian', 'details'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'name'             => 'required|max_length[255]',
        'asset_code'       => 'required|max_length[50]|is_unique[assets.asset_code,id,{id}]',
        'category'         => 'required|max_length[50]',
        'status'           => 'required|in_list[Active,Maintenance,Disposed,WrittenOff]',
        'acquisition_date' => 'required|valid_date',
        'acquisition_cost' => 'required|numeric',
    ];
}
