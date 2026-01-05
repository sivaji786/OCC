<?php

namespace App\Models;

use CodeIgniter\Model;

class LocationModel extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name', 'city', 'country', 'address', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'city' => 'permit_empty|max_length[100]',
        'country' => 'permit_empty|max_length[100]',
        'status' => 'permit_empty|in_list[Active,Inactive]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
