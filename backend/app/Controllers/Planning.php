<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BudgetModel;
use App\Models\ForecastModel;

class Planning extends ResourceController
{
    protected $budgetModel;
    protected $forecastModel;

    public function __construct()
    {
        $this->budgetModel = new BudgetModel();
        $this->forecastModel = new ForecastModel();
    }

    // --- Budgets ---

    public function getBudgets()
    {
        $data = $this->budgetModel->findAll();
        return $this->respond($data);
    }

    public function createBudget()
    {
        $data = $this->request->getJSON(true);
        if ($this->budgetModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->budgetModel->errors());
    }

    public function updateBudget($id = null)
    {
        $data = $this->request->getJSON(true);
        if ($this->budgetModel->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->failValidationErrors($this->budgetModel->errors());
    }

    // --- Forecasts ---

    public function getForecasts()
    {
        $data = $this->forecastModel->findAll();
        return $this->respond($data);
    }

    public function createForecast()
    {
        $data = $this->request->getJSON(true);
        if ($this->forecastModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->forecastModel->errors());
    }
}
