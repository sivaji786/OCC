<?php

namespace App\Models;

use CodeIgniter\Model;

class RevenueRecognitionModel extends Model
{
    protected $table            = 'revenue_recognition_events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'contract_id',
        'period',
        'amount',
        'recognition_type',
        'linked_journal_id',
        'notes',
        'created_at'
    ];

    protected $useTimestamps = true; // generated created_at
    protected $updatedField  = ''; // No updated_at field in migration, or add it? Migration had created_at.
    protected $createdField  = 'created_at';
}
