<?php

namespace App\Models;

use CodeIgniter\Model;

class PartnerCommunicationModel extends Model
{
    protected $table            = 'partner_communications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'partner_id', 'project_id', 'type', 'channel', 'message', 'sent_by', 'sent_at', 'is_read'
    ];

    protected $useTimestamps = false; // Only sent_at, handled manually or by DB

    protected $validationRules = [
        'partner_id' => 'required|integer',
        'message' => 'required'
    ];
}
