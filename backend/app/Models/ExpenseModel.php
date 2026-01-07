<?php

namespace App\Models;

use CodeIgniter\Model;

class ExpenseModel extends Model
{
    protected $table            = 'expenses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'cost_center_id', 'category', 'vendor_id', 'description', 
        'amount', 'currency', 'incurred_date', 'status', 
        'linked_journal_id', 'project_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'cost_center_id' => 'required',
        'amount'         => 'required|numeric',
        'category'       => 'required',
        'incurred_date'  => 'required|valid_date',
    ];
}
