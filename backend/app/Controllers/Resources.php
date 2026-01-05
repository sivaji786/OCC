<?php

namespace App\Controllers;

use App\Models\ResourceModel;
use App\Models\ResourceSkillModel;
use App\Models\ResourceAllocationModel;
use CodeIgniter\RESTful\ResourceController;

class Resources extends ResourceController
{
    protected $modelName = 'App\Models\ResourceModel';
    protected $format    = 'json';

    public function index()
    {
        $resources = $this->model->findAll();
        
        // Get skills for each resource
        $skillModel = new ResourceSkillModel();
        foreach ($resources as &$resource) {
            $resource['skills'] = $skillModel->where('resource_id', $resource['id'])->findAll();
        }
        
        return $this->respond($resources);
    }

    public function show($id = null)
    {
        $resource = $this->model->find($id);
        if (!$resource) {
            return $this->failNotFound('Resource not found');
        }

        // Get skills
        $skillModel = new ResourceSkillModel();
        $resource['skills'] = $skillModel->where('resource_id', $id)->findAll();

        // Get allocations
        $allocationModel = new ResourceAllocationModel();
        $resource['allocations'] = $allocationModel->where('resource_id', $id)->findAll();

        return $this->respond($resource);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        
        if ($this->model->insert($data)) {
            $id = $this->model->getInsertID();
            
            // Add skills if provided
            if (isset($data['skills']) && is_array($data['skills'])) {
                $skillModel = new ResourceSkillModel();
                foreach ($data['skills'] as $skill) {
                    $skill['resource_id'] = $id;
                    $skillModel->insert($skill);
                }
            }
            
            return $this->respondCreated([
                'message' => 'Resource created successfully',
                'id' => $id
            ]);
        }
        
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        
        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Resource updated successfully']);
        }
        
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Resource deleted successfully']);
        }
        
        return $this->failNotFound('Resource not found');
    }

    public function available()
    {
        $resources = $this->model->where('availability_status', 'Available')->findAll();
        return $this->respond($resources);
    }

    public function allocate()
    {
        $data = $this->request->getJSON(true);
        $allocationModel = new ResourceAllocationModel();
        
        if ($allocationModel->insert($data)) {
            // Update resource availability status
            $this->model->update($data['resource_id'], [
                'availability_status' => 'Allocated'
            ]);
            
            return $this->respondCreated([
                'message' => 'Resource allocated successfully',
                'id' => $allocationModel->getInsertID()
            ]);
        }
        
        return $this->fail($allocationModel->errors());
    }
}
