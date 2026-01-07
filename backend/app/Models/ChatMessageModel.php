<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table            = 'chat_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'chat_room_id', 'sender_id', 'sender_type', 'message', 'attachments', 'sent_at', 'is_read_at'
    ];

    protected $useTimestamps = false; 

    protected $validationRules = [
        'chat_room_id' => 'required|integer',
        'message' => 'required'
    ];
}
