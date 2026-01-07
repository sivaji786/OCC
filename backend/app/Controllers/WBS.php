<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class WBS extends ResourceController
{
    protected $modelName = 'App\Models\WbsModel';
    protected $format    = 'json';

    public function index()
    {
        $projectId = $this->request->getGet('project_id');
        if ($projectId) {
            $data = $this->model->where('project_id', $projectId)->orderBy('sequence', 'ASC')->findAll();
        } else {
            // Ideally valid to list all WBS but usually context is project
            $data = $this->model->findAll();
        }
        return $this->respond($data);
    }

    public function tree($projectId = null)
    {
        if (!$projectId) {
            return $this->failValidationError('Project ID required');
        }

        $allWbs = $this->model->where('project_id', $projectId)->orderBy('sequence', 'ASC')->findAll();
        
        // Build tree
        $tree = $this->buildTree($allWbs);
        return $this->respond($tree);
    }

    private function buildTree(array $elements, $parentId = null)
    {
        $branch = array();
        foreach ($elements as $element) {
            if ($element['parent_wbs_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }
        return $branch;
    }

    // Standard CRUD provided by ResourceController methods: show, create, update, delete
    // We override create/update for additional logic if needed, but default is often okay for prototype.
    // Let's implement basics to be safe.

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) return $this->failNotFound('WBS not found');
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respondCreated($data, 'WBS Created');
    }

    public function update($id = null)
    {
        $data = $this->request->getRawInput();
        if (!$this->model->update($id, $data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respond($data, 200, 'WBS Updated');
    }

    public function delete($id = null)
    {
        if (!$this->model->delete($id)) {
            return $this->failNotFound('WBS not found');
        }
        return $this->respondDeleted(['id' => $id], 'WBS Deleted');
    }
}
