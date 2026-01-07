<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerPortalAccessModel extends Model
{
    protected $table            = 'partner_portal_access';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'user_email', 'password_hash', 'portal_access_token', 'access_level', 'expires_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'user_email' => 'required|valid_email'
    ];
}
