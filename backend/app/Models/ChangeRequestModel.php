<?php

namespace App\Models;

use CodeIgniter\Model;

class ChangeRequestModel extends Model
{
    protected $table            = 'change_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id', 'wbs_id', 'type', 'title', 'description', 
        'impact_assessment', 'status', 'priority', 'requested_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules      = [
        'project_id'    => 'required|integer',
        'title'         => 'required|max_length[255]',
        'type'          => 'in_list[Scope,Schedule,Cost,Quality,Other]',
        'status'        => 'in_list[Draft,Submitted,Assessed,Approved,Rejected,Implemented]',
    ];
}
