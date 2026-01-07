<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Risks extends ResourceController
{
    protected $modelName = 'App\Models\OperationalRiskModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respondCreated($data);
    }

    public function heatmap() {
        // Return structured data for heatmap (matrix of likelihood x impact)
        $risks = $this->model->findAll();
        $heatmap = [];
        // Group by impact/likelihood
        // ... logic ...
        return $this->respond($risks); // For now just return list, frontend can map
    }
}
