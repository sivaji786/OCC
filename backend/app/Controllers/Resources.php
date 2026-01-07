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
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;
        $search = $this->request->getVar('search');
        $sortBy = $this->request->getVar('sort_by') ?? 'last_name';
        $sortOrder = $this->request->getVar('sort_order') ?? 'ASC';

        $model = $this->model;

        if ($search) {
            $model->groupStart()
                ->like('first_name', $search)
                ->orLike('last_name', $search)
                ->orLike('email', $search)
                ->orLike('role', $search)
                ->groupEnd();
        }

        $model->orderBy($sortBy, $sortOrder);
        
        $resources = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;
        
        // Get skills for each resource (efficiently?)
        // Ideally we eager load, but CI4 Model doesn't support eager loading relations out of the box easily without Entity.
        // Doing loop for now on paginated subset (max 10-20 items), which is acceptable.
        $skillModel = new ResourceSkillModel();
        foreach ($resources as &$resource) {
            $resource['skills'] = $skillModel->where('resource_id', $resource['id'])->findAll();
        }
        
        return $this->respond([
            'data' => $resources,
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
