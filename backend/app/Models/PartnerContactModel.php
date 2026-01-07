<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerContactModel extends Model
{
    protected $table            = 'partner_contacts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'contact_name', 'role', 'email', 'phone', 'is_primary'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'contact_name' => 'required',
        'email' => 'permit_empty|valid_email'
    ];
}
