<?php

namespace App\Models;

use CodeIgniter\Model;

class RightModel extends Model
{
    protected $table            = 'rights';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['name', 'module', 'description'];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'name'   => 'required|is_unique[rights.name]',
        'module' => 'required',
    ];
}
