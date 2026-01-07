<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Procurement extends ResourceController
{
    protected $modelName = 'App\Models\PurchaseOrderModel';
    protected $format    = 'json';

    public function index()
    {
        $status = $this->request->getGet('status');
        $vendorId = $this->request->getGet('vendor_id');

        $builder = $this->model->builder();
        if ($status) $builder->where('status', $status);
        if ($vendorId) $builder->where('vendor_id', $vendorId);
        
        $data = $builder->get()->getResultArray();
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

    public function receive($id = null) {
        // Logic to receive goods -> create InventoryTransaction -> update PO status
        $this->model->update($id, ['status' => 'Received']);
        // Simplified for now
        return $this->respond(['message' => 'Goods Received']);
    }
}
