<?php

namespace App\Models;

use CodeIgniter\Model;

class JournalModel extends Model
{
    protected $table            = 'journals';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'journal_number', 'date', 'description', 'source_module', 
        'reference_id', 'created_by', 'approved_by', 'approved_at', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'journal_number' => 'required|is_unique[journals.journal_number,id,{id}]',
        'date'           => 'required|valid_date',
        'description'    => 'required',
    ];
}
