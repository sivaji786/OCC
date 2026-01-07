<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectDocumentModel extends Model
{
    protected $table            = 'project_documents';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id', 'wbs_id', 'category', 'title', 'file_path', 'version',
        'status', 'uploaded_by', 'approved_by', 'approved_at'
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
        'file_path'     => 'required',
        'category'      => 'in_list[Plan,Spec,Deliverable,Report,Other]',
    ];
}
