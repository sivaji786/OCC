<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceModel extends Model
{
    protected $table            = 'invoices';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'invoice_number', 'contract_id', 'customer_id', 'issue_date', 
        'due_date', 'amount', 'currency', 'status', 'linked_journal_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'invoice_number' => 'required|is_unique[invoices.invoice_number,id,{id}]',
        'amount'         => 'required|numeric',
    ];
}
