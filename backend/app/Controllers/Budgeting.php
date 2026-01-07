<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BudgetModel;
use App\Models\BudgetLineModel;
use App\Models\ForecastModel;
use App\Models\ForecastLineModel;

class Budgeting extends ResourceController
{
    protected $budgetModel;
    protected $budgetLineModel;
    protected $forecastModel;
    protected $forecastLineModel;

    public function __construct()
    {
        $this->budgetModel = new BudgetModel();
        $this->budgetLineModel = new BudgetLineModel();
        $this->forecastModel = new ForecastModel();
        $this->forecastLineModel = new ForecastLineModel();
    }

    // --- Budgets ---

    public function getBudgets()
    {
        $data = $this->budgetModel->orderBy('id', 'DESC')->findAll();
        return $this->respond($data);
    }

    public function getBudget($id = null)
    {
        $budget = $this->budgetModel->find($id);
        if (!$budget) return $this->failNotFound('Budget not found');

        $lines = $this->budgetLineModel->where('budget_id', $id)->findAll();
        $budget['lines'] = $lines;

        return $this->respond($budget);
    }

    public function createBudget()
    {
        $json = $this->request->getJSON(true);
        $header = $json['header'] ?? $json;
        $lines = $json['lines'] ?? [];

        $db = \Config\Database::connect();
        $db->transStart();

        $header['created_at'] = date('Y-m-d H:i:s');
        $id = $this->budgetModel->insert($header);
        
        if ($id) {
            foreach ($lines as $line) {
                $line['budget_id'] = $id;
                $this->budgetLineModel->insert($line);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to create budget');
        }

        return $this->respondCreated(['id' => $id, 'message' => 'Budget created']);
    }

    // --- Forecasts (Rolling & Scenario) ---

    public function getForecasts()
    {
        $data = $this->forecastModel->orderBy('id', 'DESC')->findAll();
        return $this->respond($data);
    }

    public function getForecast($id = null)
    {
        $forecast = $this->forecastModel->find($id);
        if (!$forecast) return $this->failNotFound('Forecast not found');

        $lines = $this->forecastLineModel->where('forecast_id', $id)->findAll();
        $forecast['lines'] = $lines;

        return $this->respond($forecast);
    }

    public function createForecast()
    {
        $json = $this->request->getJSON(true);
        $header = $json['header'] ?? $json;
        $lines = $json['lines'] ?? []; 

        $db = \Config\Database::connect();
        $db->transStart();

        $header['created_at'] = date('Y-m-d H:i:s');
        $id = $this->forecastModel->insert($header);

        if ($id) {
            foreach ($lines as $line) {
                $line['forecast_id'] = $id;
                $this->forecastLineModel->insert($line);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to create forecast');
        }

        return $this->respondCreated(['id' => $id, 'message' => 'Forecast created']);
    }

    public function generateRollingForecast()
    {
        $json = $this->request->getJSON(true);
        $name = $json['name'];
        $baseBudgetId = $json['base_budget_id'];
        $startPeriod = $json['start_period']; // YYYY-MM
        $endPeriod = $json['end_period'];     // YYYY-MM

        if (!$baseBudgetId || !$startPeriod || !$endPeriod) {
            return $this->fail('Missing required parameters');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Create Forecast Header
        $forecastId = $this->forecastModel->insert([
            'name' => $name,
            'type' => 'Rolling',
            'horizon' => 'Monthly',
            'start_period' => $startPeriod,
            'end_period' => $endPeriod,
            'base_budget_id' => $baseBudgetId,
            'created_by' => 1, // Mock user
            'created_at' => date('Y-m-d H:i:s')
        ]);

        if (!$forecastId) {
            return $this->failServerError('Failed to create forecast header');
        }

        // 2. Iterate periods and fetch data
        $currentDate = new \DateTime($startPeriod . '-01');
        $endDate = new \DateTime($endPeriod . '-01');
        $today = new \DateTime(date('Y-m-01')); // Start of current month

        $generatedLines = [];

        while ($currentDate <= $endDate) {
            $period = $currentDate->format('Y-m');

            if ($currentDate < $today) {
                // PAST: Fetch Actuals from Journals
                // Sum (debit - credit) for each account in this period
                // Note: We need to group by account_id
                
                // Need to join journals to check transaction_date
                $builder = $db->table('journal_lines');
                $builder->select('journal_lines.account_id, SUM(journal_lines.debit_amount - journal_lines.credit_amount) as net_amount');
                $builder->join('journals', 'journals.id = journal_lines.journal_id');
                $builder->where('journals.status', 'Posted');
                $builder->like('journals.transaction_date', $period, 'after'); // period is YYYY-MM
                $builder->groupBy('journal_lines.account_id');
                $query = $builder->get();
                $actuals = $query->getResultArray();

                foreach ($actuals as $row) {
                    $generatedLines[] = [
                        'forecast_id' => $forecastId,
                        'account_id' => $row['account_id'],
                        'period' => $period,
                        'amount' => $row['net_amount'],
                        'scenario_label' => 'Actuals'
                    ];
                }

            } else {
                // FUTURE: Fetch from Base Budget
                $builder = $db->table('budget_lines');
                $builder->select('account_id, amount');
                $builder->where('budget_id', $baseBudgetId);
                $builder->where('period', $period);
                $query = $builder->get();
                $budgeted = $query->getResultArray();

                foreach ($budgeted as $row) {
                    $generatedLines[] = [
                        'forecast_id' => $forecastId,
                        'account_id' => $row['account_id'],
                        'period' => $period,
                        'amount' => $row['amount'],
                        'scenario_label' => 'Budget'
                    ];
                }
            }

            $currentDate->modify('+1 month');
        }

        if (!empty($generatedLines)) {
            $this->forecastLineModel->insertBatch($generatedLines);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
             return $this->failServerError('Failed to generate forecast lines');
        }

        return $this->respondCreated(['id' => $forecastId, 'message' => 'Rolling Forecast Generated successfully']);
    }

    public function copyBudget()
    {
        $json = $this->request->getJSON(true);
        $sourceId = $json['source_id'];
        $newVersionName = $json['version_name'] ?? 'Copy';

        $sourceBudget = $this->budgetModel->find($sourceId);
        if (!$sourceBudget) return $this->failNotFound('Source budget not found');

        $db = \Config\Database::connect();
        $db->transStart();

        // Clone Header
        $newHeader = $sourceBudget;
        unset($newHeader['id']);
        unset($newHeader['created_at']);
        unset($newHeader['updated_at']);
        $newHeader['version_name'] = $newVersionName;
        $newHeader['status'] = 'Draft';
        $newHeader['created_at'] = date('Y-m-d H:i:s');
        
        $newId = $this->budgetModel->insert($newHeader);

        // Clone Lines
        $lines = $this->budgetLineModel->where('budget_id', $sourceId)->findAll();
        if (!empty($lines)) {
            $newLines = [];
            foreach ($lines as $line) {
                unset($line['id']);
                $line['budget_id'] = $newId;
                $newLines[] = $line;
            }
            $this->budgetLineModel->insertBatch($newLines);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to copy budget');
        }

        return $this->respondCreated(['id' => $newId, 'message' => 'Budget copied successfully']);
    }

    public function copyForecast()
    {
        $json = $this->request->getJSON(true);
        $sourceId = $json['source_id']; // This could be a Budget ID or a Forecast ID? 
        // For simplicity, let's assume we are copying a Forecast to a new "Scenario" Forecast
        // OR we might want to copy a Budget TO a Forecast (Scenario Planning base)
        
        $sourceType = $json['source_type']; // 'Budget' or 'Forecast'
        $newName = $json['name'];
        $scenarioLabel = $json['scenario_label'] ?? 'Scenario 1';

        $db = \Config\Database::connect();
        $db->transStart();

        $sourceLines = [];
        $headerData = [];

        if ($sourceType === 'Budget') {
            $sourceBudget = $this->budgetModel->find($sourceId);
            if (!$sourceBudget) return $this->failNotFound('Source budget not found');

            // Create Forecast Header from Budget
            $headerData = [
                'name' => $newName,
                'type' => 'Scenario',
                'horizon' => 'Monthly',
                'start_period' => $sourceBudget['fiscal_year'] . '-01', // Example logic
                'end_period' => $sourceBudget['fiscal_year'] . '-12',
                'base_budget_id' => $sourceId,
                'created_by' => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $lines = $this->budgetLineModel->where('budget_id', $sourceId)->findAll();
            foreach ($lines as $line) {
                $sourceLines[] = [
                    'account_id' => $line['account_id'],
                    'period' => $line['period'],
                    'amount' => $line['amount'],
                    'scenario_label' => $scenarioLabel
                ];
            }

        } else {
            $sourceForecast = $this->forecastModel->find($sourceId);
            if (!$sourceForecast) return $this->failNotFound('Source forecast not found');

            $headerData = $sourceForecast;
            unset($headerData['id']);
            unset($headerData['created_at']);
            unset($headerData['updated_at']);
            $headerData['name'] = $newName;
            $headerData['type'] = 'Scenario'; // Force type to Scenario
            $headerData['created_at'] = date('Y-m-d H:i:s');

            $lines = $this->forecastLineModel->where('forecast_id', $sourceId)->findAll();
            foreach ($lines as $line) {
                $sourceLines[] = [
                    'account_id' => $line['account_id'],
                    'period' => $line['period'],
                    'amount' => $line['amount'],
                    'scenario_label' => $scenarioLabel
                ];
            }
        }

        $newForecastId = $this->forecastModel->insert($headerData);

        if (!empty($sourceLines)) {
            $batch = [];
            foreach ($sourceLines as $line) {
                $line['forecast_id'] = $newForecastId;
                $batch[] = $line;
            }
            $this->forecastLineModel->insertBatch($batch);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Failed to copy forecast/create scenario');
        }

        return $this->respondCreated(['id' => $newForecastId, 'message' => 'Scenario created successfully']);
    }
}
