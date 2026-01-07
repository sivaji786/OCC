<?php

namespace App\Models;

use CodeIgniter\Model;

class InventoryItemModel extends Model
{
    protected $table            = 'inventory_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'item_code', 'name', 'category', 'unit', 'current_stock',
        'min_stock', 'max_stock', 'reorder_point', 'lead_time_days',
        'unit_cost', 'valuation_method'
    ];
    protected $useTimestamps = true;
    protected $validationRules = [
        'item_code' => 'required|is_unique[inventory_items.item_code,id,{id}]',
        'name' => 'required',
    ];
}
