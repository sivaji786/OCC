<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerDocumentModel extends Model
{
    protected $table            = 'partner_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'category', 'file_path', 'version'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'category' => 'required',
        'file_path' => 'required'
    ];
}
