<?php

namespace App\Models;

use CodeIgniter\Model;

class ResourceSkillModel extends Model
{
    protected $table = 'resource_skills';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'resource_id',
        'skill_name',
        'proficiency_level',
        'years_of_experience'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Validation
    protected $validationRules = [
        'resource_id' => 'required|integer',
        'skill_name' => 'required|max_length[100]',
        'proficiency_level' => 'required|in_list[Beginner,Intermediate,Advanced,Expert]',
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
}
