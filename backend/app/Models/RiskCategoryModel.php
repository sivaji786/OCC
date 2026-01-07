<?php

namespace App\Models;

use CodeIgniter\Model;

class RiskCategoryModel extends Model
{
    protected $table            = 'risk_categories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'description', 'status'];
    protected $useTimestamps    = false;
}
