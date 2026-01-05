<?php

namespace App\Controllers;

use App\Models\InvestmentInitiativeModel;
use CodeIgniter\RESTful\ResourceController;

class Investments extends ResourceController
{
    protected $modelName = 'App\Models\InvestmentInitiativeModel';
    protected $format    = 'json';

    public function index()
    {
        $investments = $this->model->findAll();
        return $this->respond($investments);
    }

    public function show($id = null)
    {
        $investment = $this->model->find($id);
        if (!$investment) {
            return $this->failNotFound('Investment not found');
        }
        return $this->respond($investment);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        if ($this->model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->respondDeleted(['id' => $id]);
        }
        return $this->failNotFound('Investment not found');
    }

    // Sub-resources

    public function getDocuments($id = null)
    {
        $model = new \App\Models\InvestmentDocumentModel();
        $data = $model->where('investment_id', $id)->findAll();
        return $this->respond($data);
    }

    public function addDocument($id = null)
    {
        $model = new \App\Models\InvestmentDocumentModel();
        $data = $this->request->getJSON(true);
        $data['investment_id'] = $id; 
        
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function getDueDiligence($id = null)
    {
        $model = new \App\Models\DueDiligenceItemModel();
        $data = $model->where('investment_id', $id)->findAll();
        return $this->respond($data);
    }

    public function addDueDiligence($id = null)
    {
        $model = new \App\Models\DueDiligenceItemModel();
        $data = $this->request->getJSON(true);
        $data['investment_id'] = $id;

        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function getFinancials($id = null)
    {
        $kpiModel = new \App\Models\FinancialKPIRecordModel();
        $scenarioModel = new \App\Models\FinancialScenarioModel();

        $data = [
            'kpi_records' => $kpiModel->where('investment_id', $id)->findAll(),
            'scenarios' => $scenarioModel->where('investment_id', $id)->findAll()
        ];
        return $this->respond($data);
    }

    public function addFinancialRecord($id = null)
    {
        $model = new \App\Models\FinancialKPIRecordModel();
        $data = $this->request->getJSON(true);
        $data['investment_id'] = $id;

        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function addFinancialScenario($id = null)
    {
        $model = new \App\Models\FinancialScenarioModel();
        $data = $this->request->getJSON(true);
        $data['investment_id'] = $id;

        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function getExitStrategy($id = null)
    {
        $model = new \App\Models\ExitStrategyModel();
        $data = $model->where('investment_id', $id)->first(); // Assuming one per investment
        
        if (!$data) {
             return $this->respond(null, 200);
        }
        return $this->respond($data);
    }

    public function updateExitStrategy($id = null)
    {
        $model = new \App\Models\ExitStrategyModel();
        $data = $this->request->getJSON(true);
        
        // check if exists
        $existing = $model->where('investment_id', $id)->first();
        if ($existing) {
            $model->update($existing['id'], $data);
            return $this->respond($data);
        } else {
            $data['investment_id'] = $id;
            $model->insert($data);
            return $this->respondCreated($data);
        }
    }
}
