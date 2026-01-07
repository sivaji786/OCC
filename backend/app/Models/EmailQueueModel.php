<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailQueueModel extends Model
{
    protected $table = 'email_queue';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'to_email',
        'subject',
        'body',
        'template',
        'data',
        'status',
        'attempts',
        'sent_at',
        'created_at'
    ];
    protected $useTimestamps = false;
}
