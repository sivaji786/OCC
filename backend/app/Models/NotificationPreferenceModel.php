<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationPreferenceModel extends Model
{
    protected $table = 'notification_preferences';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id',
        'category',
        'in_app_enabled',
        'email_enabled',
        'created_at',
        'updated_at'
    ];
    protected $useTimestamps = true;
}
