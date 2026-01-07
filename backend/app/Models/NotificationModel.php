<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'type',
        'category',
        'title',
        'message',
        'data',
        'link',
        'is_read',
        'read_at',
        'created_at'
    ];
    protected $useTimestamps = false;
}
