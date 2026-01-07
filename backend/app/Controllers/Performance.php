<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Performance extends ResourceController
{
    protected $modelName = 'App\Models\PerformanceKpiModel';
    protected $format    = 'json';

    public function index()
    {
        $deptId = $this->request->getGet('department_id');
        $period = $this->request->getGet('period');
        
        $builder = $this->model->builder();
        if ($deptId) $builder->where('department_id', $deptId);
        if ($period) $builder->where('period', $period);
        
        $data = $builder->get()->getResultArray();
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

    public function update($id = null)
    {
        $data = $this->request->getRawInput();
        if (!$this->model->update($id, $data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respond($data);
    }
}
