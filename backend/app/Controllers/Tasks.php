<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Tasks extends ResourceController
{
    protected $modelName = 'App\Models\TaskModel';
    protected $format    = 'json';

    public function index()
    {
        // Support filtering by wbs_id, project (via join if needed), user_id
        $wbsId = $this->request->getGet('wbs_id');
        $userId = $this->request->getGet('assigned_to_user_id');

        $builder = $this->model->builder();
        
        if ($wbsId) {
            $builder->where('wbs_id', $wbsId);
        }
        if ($userId) {
            $builder->where('assigned_to_user_id', $userId);
        }
        
        // If project_id provided, we need to join project_wbs
        $projectId = $this->request->getGet('project_id');
        if ($projectId) {
            $builder->join('project_wbs', 'project_wbs.id = project_tasks.wbs_id');
            $builder->where('project_wbs.project_id', $projectId);
            $builder->select('project_tasks.*'); // Ensure we get task fields
        }

        $data = $builder->get()->getResultArray();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) return $this->failNotFound('Task not found');
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respondCreated($data, 'Task Created');
    }

    public function update($id = null)
    {
        $data = $this->request->getRawInput();
        if (!$this->model->update($id, $data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respond($data, 200, 'Task Updated');
    }

    public function delete($id = null)
    {
        if (!$this->model->delete($id)) {
            return $this->failNotFound('Task not found');
        }
        return $this->respondDeleted(['id' => $id], 'Task Deleted');
    }
    
    // Custom endpoints
    public function assign($id = null) {
        // Simple assignment to user/team
        $data = $this->request->getRawInput();
        if (!$this->model->update($id, $data)) {
             return $this->fail($this->model->errors());
        }
        // TODO: Also create TaskAssignment entry if using advanced resource mgmt
        return $this->respond(['message' => 'Task assigned']);
    }

    public function updateStatus($id = null) {
        $status = $this->request->getVar('status');
        if (!in_array($status, ['NotStarted', 'InProgress', 'Review', 'Completed', 'Blocked'])) {
            return $this->failValidationError('Invalid status');
        }
        
        $this->model->update($id, ['status' => $status]);
        // Auto-notify logic here (e.g. creating notification record)
        
        return $this->respond(['message' => 'Status updated']);
    }
}
