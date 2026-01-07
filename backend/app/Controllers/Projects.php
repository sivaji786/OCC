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
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;
        $search = $this->request->getVar('search');
        $sortBy = $this->request->getVar('sort_by') ?? 'created_at';
        $sortOrder = $this->request->getVar('sort_order') ?? 'DESC';

        $model = $this->model;

        if ($search) {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('description', $search)
                ->orLike('code', $search)
                ->groupEnd();
        }

        // Apply filters if passed
        $status = $this->request->getVar('status');
        if ($status) {
            $model->where('status', $status);
        }

        $model->orderBy($sortBy, $sortOrder);

        $data = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;

        return $this->respond([
            'data' => $data,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$limit,
                'total_records' => $pager->getTotal('default'),
                'total_pages' => $pager->getPageCount('default')
            ]
        ]);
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
