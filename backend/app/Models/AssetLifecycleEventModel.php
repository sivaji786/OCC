<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetLifecycleEventModel extends Model
{
    protected $table            = 'asset_lifecycle_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'asset_id', 'event_type', 'event_date', 
        'description', 'cost', 'performed_by'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules    = [
        'asset_id'    => 'required|integer',
        'event_type'  => 'required|in_list[Maintenance,Repair,Upgrade,Disposal,Transfer,Valuation]',
        'event_date'  => 'required|valid_date',
        'cost'        => 'numeric',
    ];
}
