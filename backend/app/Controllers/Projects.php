<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProjectMilestoneModel;
use App\Models\ProjectRiskModel;
use App\Models\ProjectSupplierModel;

class Projects extends ResourceController
{
    protected $modelName = 'App\Models\ProjectModel';
    protected $format = 'json';

    public function index()
    {
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->failNotFound('Project not found');
        }
        return $this->respond($project);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated(['message' => 'Project created', 'id' => $this->model->getInsertID()]);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Project updated']);
        }
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Project deleted']);
        }
        return $this->failNotFound('Project not found');
    }

    // Get milestones for a project
    public function getMilestones($projectId)
    {
        $milestoneModel = new ProjectMilestoneModel();
        $milestones = $milestoneModel->where('project_id', $projectId)->findAll();
        return $this->respond($milestones);
    }

    // Get risks for a project
    public function getRisks($projectId)
    {
        $riskModel = new ProjectRiskModel();
        $risks = $riskModel->where('project_id', $projectId)->findAll();
        return $this->respond($risks);
    }

    // Get resources assigned to a project
    public function getResources($projectId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('project_resource_assignments pra');
        $builder->select('pra.*, r.first_name, r.last_name, r.email, r.role, r.resource_type');
        $builder->join('resources r', 'r.id = pra.resource_id');
        $builder->where('pra.project_id', $projectId);
        $resources = $builder->get()->getResultArray();
        return $this->respond($resources);
    }

    // Get suppliers for a project
    public function getSuppliers($projectId)
    {
        $supplierModel = new ProjectSupplierModel();
        $suppliers = $supplierModel->where('project_id', $projectId)->findAll();
        return $this->respond($suppliers);
    }
}
