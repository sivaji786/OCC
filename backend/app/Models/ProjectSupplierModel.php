<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectSupplierModel extends Model
{
    protected $table = 'project_suppliers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'project_id',
        'supplier_name',
        'contact_person',
        'email',
        'phone',
        'service_category',
        'contract_value',
        'contract_start_date',
        'contract_end_date',
        'status'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'project_id' => 'required|integer',
        'supplier_name' => 'required|max_length[255]',
        'email' => 'permit_empty|valid_email',
        'status' => 'permit_empty|in_list[Active,Inactive,Pending]',
    ];

    protected $validationMessages = [];
    protected $skipValidation = false;
}
