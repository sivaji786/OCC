<?php

namespace App\Models;

use CodeIgniter\Model;

class SopModel extends Model
{
    protected $table            = 'sops';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'code', 'title', 'category', 'version', 'effective_date',
        'content', 'steps', 'owner_department', 'frequency', 'status'
    ];
    protected $useTimestamps = true;
    protected $validationRules = [
        'code' => 'required|is_unique[sops.code,id,{id}]',
        'title' => 'required',
    ];
}
