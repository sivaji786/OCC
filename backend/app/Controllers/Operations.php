<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Operations extends ResourceController
{
    protected $modelName = 'App\Models\SopModel';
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
    
    // Additional workflow execution endpoints could go here if separate controller not needed
}
