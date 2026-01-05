<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table = 'departments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['code', 'name', 'manager_name', 'description', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'code' => 'required|max_length[50]|is_unique[departments.code,id,{id}]',
        'name' => 'required|max_length[255]',
        'status' => 'permit_empty|in_list[Active,Inactive]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
