<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Timesheets extends ResourceController
{
    protected $modelName = 'App\Models\TimesheetModel';
    protected $format    = 'json';

    public function index()
    {
        $userId = $this->request->getGet('user_id');
        $start = $this->request->getGet('start_date');
        $end = $this->request->getGet('end_date');
        $taskId = $this->request->getGet('task_id');

        $builder = $this->model->builder();
        if ($userId) $builder->where('user_id', $userId);
        if ($taskId) $builder->where('task_id', $taskId);
        if ($start) $builder->where('date >=', $start);
        if ($end) $builder->where('date <=', $end);

        $data = $builder->get()->getResultArray();
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getPost();
        // Validation handled in Model
        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors());
        }
        return $this->respondCreated($data, 'Timesheet Logged');
    }

    public function bulkApprove() {
        $ids = $this->request->getVar('ids'); // Array of IDs
        $approverId = $this->request->getVar('approved_by');

        if (!is_array($ids)) {
            return $this->failValidationError('IDs must be array');
        }

        $data = [
            'approved' => true,
            'approved_by' => $approverId,
            'approved_at' => date('Y-m-d H:i:s')
        ];

        $this->model->whereIn('id', $ids)->set($data)->update();
        return $this->respond(['message' => 'Timesheets approved']);
    }
}
