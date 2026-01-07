<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Inventory extends ResourceController
{
    protected $modelName = 'App\Models\InventoryItemModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->findAll();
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

    public function adjust() {
        // Adjust stock level (create transaction and update item)
        $itemId = $this->request->getPost('item_id');
        $qty = $this->request->getPost('quantity'); // + or -
        
        $item = $this->model->find($itemId);
        if (!$item) return $this->failNotFound('Item not found');
        
        $newStock = $item['current_stock'] + $qty;
        $this->model->update($itemId, ['current_stock' => $newStock]);
        
        return $this->respond(['message' => 'Stock Adjusted', 'new_stock' => $newStock]);
    }
}
