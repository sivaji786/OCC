<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table            = 'purchase_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'po_number', 'vendor_id', 'project_id', 'issue_date', 'expected_delivery_date',
        'line_items', 'total_amount', 'status'
    ];
    protected $useTimestamps = true;
    protected $validationRules = [
        'po_number' => 'required|is_unique[purchase_orders.po_number,id,{id}]',
        'vendor_id' => 'required|integer',
        'line_items' => 'required', // Text/JSON
    ];
}
