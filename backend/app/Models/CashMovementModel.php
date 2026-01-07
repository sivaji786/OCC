<?php

namespace App\Models;

use CodeIgniter\Model;

class CashMovementModel extends Model
{
    protected $table            = 'cash_movements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'bank_account_id', 'movement_date', 'type', 'category', 
        'amount', 'description', 'linked_journal_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null; // only created_at in schema

    protected $validationRules = [
        'bank_account_id' => 'required',
        'amount'          => 'required|numeric',
        'type'            => 'required',
    ];
}
