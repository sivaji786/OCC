<?php

namespace App\Models;

use CodeIgniter\Model;

class RoleRightModel extends Model
{
    protected $table            = 'role_rights';
    protected $returnType       = 'array';
    protected $allowedFields    = ['role_id', 'right_id'];
    protected $useTimestamps    = false;
}
