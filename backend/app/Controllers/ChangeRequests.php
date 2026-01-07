<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class ChangeRequests extends ResourceController
{
    protected $modelName = 'App\Models\ChangeRequestModel';
    protected $format    = 'json';

    public function index()
    {
        $projectId = $this->request->getGet('project_id');
        if ($projectId) {
            $data = $this->model->where('project_id', $projectId)->findAll();
        } else {
            $data = $this->model->findAll();
        }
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

    public function assess($id = null) {
        $impact = $this->request->getVar('impact_assessment'); // JSON
        $this->model->update($id, [
            'impact_assessment' => json_encode($impact),
            'status' => 'Assessed'
        ]);
        return $this->respond(['message' => 'Impact Assessed']);
    }

    public function approve($id = null) {
         $status = $this->request->getVar('status'); // Approved or Rejected
         $this->model->update($id, ['status' => $status]);
         return $this->respond(['message' => 'Change Request ' . $status]);
    }
}
