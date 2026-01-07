<?php

namespace App\Models;

use CodeIgniter\Model;

class StakeholderCommunicationModel extends Model
{
    protected $table            = 'stakeholder_communications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'stakeholder_id', 'type', 'date', 'notes', 'next_action', 'owner_id'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null;

    protected $validationRules = [
        'stakeholder_id' => 'required|integer',
        'type' => 'required',
        'date' => 'required'
    ];
}
