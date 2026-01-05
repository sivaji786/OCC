<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentDocumentModel extends Model
{
    protected $table            = 'investment_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'investment_id', 'category', 'title', 'file_path', 
        'version_number', 'uploaded_by', 'uploaded_at', 
        'is_final_approved', 'approved_by', 'approved_at'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    // uploaded_at is manually handled or could be aliased if needed, 
    // but migration usage suggests manual set or db default. 
    // Let's stick to standard CI4 config for now.
    protected $createdField  = ''; 
    protected $updatedField  = '';
    protected $deletedField  = '';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
