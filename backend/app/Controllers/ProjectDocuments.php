<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class ProjectDocuments extends ResourceController
{
    protected $modelName = 'App\Models\ProjectDocumentModel';
    protected $format    = 'json';

    public function index()
    {
        $projectId = $this->request->getGet('project_id');
        if (!$projectId) return $this->failValidationError('Project ID required');

        $data = $this->model->where('project_id', $projectId)->findAll();
        return $this->respond($data);
    }

    public function upload()
    {
        // Handle file upload
        $file = $this->request->getFile('file');
        
        if (!$file->isValid()) {
             return $this->fail($file->getErrorString());
        }

        $newName = $file->getRandomName();
        $file->move(WRITEPATH . 'uploads/projects', $newName);

        $data = [
            'project_id' => $this->request->getPost('project_id'),
            'wbs_id' => $this->request->getPost('wbs_id'), // Optional
            'category' => $this->request->getPost('category'),
            'title' => $this->request->getPost('title'),
            'file_path' => 'uploads/projects/' . $newName,
            'version' => $this->request->getPost('version') ?? '1.0',
            'status' => 'Draft',
            'uploaded_by' => $this->request->getPost('uploaded_by') // Should be from Auth token
        ];

        if ($this->model->insert($data)) {
            return $this->respondCreated($data, 'Document Uploaded');
        } else {
             return $this->fail($this->model->errors());
        }
    }

    public function approve($id = null) {
        $approverId = $this->request->getVar('approved_by');
        $this->model->update($id, [
            'status' => 'Approved',
            'approved_by' => $approverId,
            'approved_at' => date('Y-m-d H:i:s')
        ]);
        return $this->respond(['message' => 'Document Approved']);
    }
}
