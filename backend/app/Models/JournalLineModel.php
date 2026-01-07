<?php

namespace App\Models;

use CodeIgniter\Model;

class JournalLineModel extends Model
{
    protected $table            = 'journal_lines';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'journal_id', 'account_id', 'debit_amount', 'credit_amount', 
        'description', 'project_id', 'cost_center_id', 'vendor_id', 'customer_id'
    ];

    protected $validationRules = [
        'journal_id' => 'required',
        'account_id' => 'required',
    ];
}
