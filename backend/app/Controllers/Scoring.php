<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Scoring extends ResourceController
{
    protected $modelName = 'App\Models\ScoringModelModel';
    protected $format    = 'json';

    // Scoring Models CRUD
    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }
        return $this->failNotFound('Scoring Model not found');
    }

    // Scoring Criteria (Sub-resource of Scoring Model)
    public function getCriteria($modelId = null)
    {
        $criteriaModel = new \App\Models\ScoringCriteriaModel();
        $data = $criteriaModel->where('scoring_model_id', $modelId)->findAll();
        return $this->respond($data);
    }

    public function addCriteria($modelId = null)
    {
        $criteriaModel = new \App\Models\ScoringCriteriaModel();
        $data = $this->request->getJSON(true);
        $data['scoring_model_id'] = $modelId;

        if ($criteriaModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($criteriaModel->errors());
    }
    
    public function deleteCriteria($criteriaId = null)
    {
        $criteriaModel = new \App\Models\ScoringCriteriaModel();
        if ($criteriaModel->delete($criteriaId)) {
            return $this->respondDeleted(['id' => $criteriaId]);
        }
        return $this->failNotFound('Criteria not found');
    }
}
