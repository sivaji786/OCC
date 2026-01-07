<?php

namespace App\Models;

use CodeIgniter\Model;

class AccountModel extends Model
{
    protected $table            = 'chart_of_accounts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false; // Assuming no soft deletes for now as prompt didn't specify deleted_at
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'name', 'description', 'type', 'parent_account_id', 'is_posting', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules      = [
        'code' => 'required|is_unique[chart_of_accounts.code,id,{id}]',
        'name' => 'required',
        'type' => 'required',
    ];
}
