<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatParticipantModel extends Model
{
    protected $table            = 'chat_participants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'chat_room_id', 'user_id', 'partner_contact_id', 'role'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = null;

    protected $validationRules = [
        'chat_room_id' => 'required|integer',
    ];
}
