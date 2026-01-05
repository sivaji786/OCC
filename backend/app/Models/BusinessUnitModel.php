<?php

namespace App\Models;

use CodeIgniter\Model;

class BusinessUnitModel extends Model
{
    protected $table = 'business_units';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['code', 'name', 'description', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'code' => 'required|max_length[50]|is_unique[business_units.code,id,{id}]',
        'name' => 'required|max_length[255]',
        'status' => 'permit_empty|in_list[Active,Inactive]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
