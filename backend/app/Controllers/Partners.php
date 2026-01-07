<?php

namespace App\Controllers;

use App\Models\PartnerModel;
use App\Models\PartnerContactModel;
use App\Models\PartnerPerformanceMetricModel;
use CodeIgniter\RESTful\ResourceController;

class Partners extends ResourceController
{
    protected $modelName = 'App\Models\PartnerModel';
    protected $format    = 'json';

    public function index()
    {
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 20;
        $search = $this->request->getVar('search');
        $type = $this->request->getVar('type');
        $tier = $this->request->getVar('tier');
        $status = $this->request->getVar('status');

        $model = $this->model;

        if ($search) {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('partner_code', $search)
                ->orLike('contact_person', $search)
                ->groupEnd();
        }

        if ($type) {
            $model->where('type', $type);
        }
        if ($tier) {
            $model->where('tier', $tier);
        }
        if ($status) {
            $model->where('relationship_status', $status);
        }

        $partners = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;

        return $this->respond([
            'data' => $partners,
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
        $partner = $this->model->find($id);
        if (!$partner) {
            return $this->failNotFound('Partner not found');
        }

        // Get Contacts
        $contactModel = new PartnerContactModel();
        $partner['contacts'] = $contactModel->where('partner_id', $id)->findAll();

        // Get recent performance metrics
        $metricModel = new PartnerPerformanceMetricModel();
        $partner['metrics'] = $metricModel->where('partner_id', $id)->orderBy('period', 'DESC')->limit(12)->findAll();

        return $this->respond($partner);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            $id = $this->model->getInsertID();
            return $this->respondCreated(['id' => $id, 'message' => 'Partner created successfully']);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Partner updated successfully']);
        }
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['message' => 'Partner deleted successfully']);
        }
        return $this->failNotFound('Partner not found');
    }

    public function updateScore($id = null)
    {
        $data = $this->request->getJSON(true);
        
        // Update partner score in partners table
        if (!$this->model->update($id, ['performance_score' => $data['score']])) {
             return $this->fail($this->model->errors());
        }

        // Log to metrics if provided
        if (isset($data['metric'])) {
            $metricModel = new PartnerPerformanceMetricModel();
            $data['metric']['partner_id'] = $id;
            $metricModel->insert($data['metric']);
        }

        return $this->respond(['message' => 'Partner score updated']);
    }
}
