<?php

namespace App\Controllers;

use App\Models\StakeholderModel;
use App\Models\StakeholderEngagementMatrixModel;
use CodeIgniter\RESTful\ResourceController;

class Stakeholders extends ResourceController
{
    protected $modelName = 'App\Models\StakeholderModel';
    protected $format    = 'json';

    public function index()
    {
        $projectId = $this->request->getVar('project_id');
        $model = $this->model;
        
        if ($projectId) {
            $model->where('project_id', $projectId);
        }
        
        $data = $model->findAll();
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        
        // Auto-calculate priority based on scores
        $power = $data['power_score'] ?? 1;
        $interest = $data['interest_score'] ?? 1;
        
        if ($power >= 4 && $interest >= 4) {
            $data['priority'] = 'High';
        } elseif ($power <= 2 && $interest <= 2) {
            $data['priority'] = 'Low';
        } else {
            $data['priority'] = 'Medium';
        }

        if ($this->model->insert($data)) {
            return $this->respondCreated(['id' => $this->model->getInsertID(), 'priority' => $data['priority']]);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Stakeholder updated successfully']);
        }
        return $this->fail($this->model->errors());
    }
    
    public function getMatrix() {
        $projectId = $this->request->getVar('project_id');
        // Return categorization
         if ($projectId) {
            $stakeholders = $this->model->where('project_id', $projectId)->findAll();
        } else {
             $stakeholders = $this->model->findAll();
        }
        
        $matrix = [
            'high_power_high_interest' => [],
            'high_power_low_interest' => [],
            'low_power_high_interest' => [],
            'low_power_low_interest' => []
        ];
        
        foreach ($stakeholders as $s) {
            $p = $s['power_score'];
            $i = $s['interest_score'];
            
            if ($p >= 3 && $i >= 3) {
                $matrix['high_power_high_interest'][] = $s;
            } elseif ($p >= 3 && $i < 3) {
                 $matrix['high_power_low_interest'][] = $s;
            } elseif ($p < 3 && $i >= 3) {
                 $matrix['low_power_high_interest'][] = $s;
            } else {
                 $matrix['low_power_low_interest'][] = $s;
            }
        }
        
        return $this->respond($matrix);
    }
}
