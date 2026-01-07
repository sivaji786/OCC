<?php

namespace App\Controllers;

use App\Models\PartnershipAgreementModel;
use CodeIgniter\RESTful\ResourceController;

class PartnershipAgreements extends ResourceController
{
    protected $modelName = 'App\Models\PartnershipAgreementModel';
    protected $format    = 'json';

    public function index()
    {
        $partnerId = $this->request->getVar('partner_id');
        $status = $this->request->getVar('status');

        $model = $this->model;
        if ($partnerId) {
            $model->where('partner_id', $partnerId);
        }
        if ($status) {
            $model->where('status', $status);
        }

        $items = $model->findAll();
        return $this->respond($items);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated(['id' => $this->model->getInsertID(), 'message' => 'Agreement created']);
        }
        return $this->fail($this->model->errors());
    }
    
    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
         if ($this->model->update($id, $data)) {
            return $this->respond(['message' => 'Agreement updated successfully']);
        }
        return $this->fail($this->model->errors());
    }

    public function calculateShare($id = null)
    {
         // Placeholder for complex calculation logic
         // Input: { period, total_revenue, total_profit }
         // Returns: { partner_share, our_share, gl_entries }
         
         $data = $this->request->getJSON(true);
         $agreement = $this->model->find($id);
         
         if (!$agreement) {
             return $this->failNotFound('Agreement not found');
         }

         $revenue = $data['total_revenue'] ?? 0;
         $profit = $data['total_profit'] ?? 0;

         $partnerShare = 0;
         if ($agreement['revenue_share_pct'] > 0) {
             $partnerShare += $revenue * ($agreement['revenue_share_pct'] / 100);
         }
         if ($agreement['profit_share_pct'] > 0) {
              $partnerShare += $profit * ($agreement['profit_share_pct'] / 100);
         }

         return $this->respond([
             'partner_share' => $partnerShare,
             'currency' => $agreement['currency'],
             'basis' => 'Calculated based on agreement terms'
         ]);
    }
}
