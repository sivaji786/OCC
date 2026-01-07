<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CapitalPoolModel;
use App\Models\CapitalPoolMovementModel;
use App\Models\InvestmentMandateModel;
use App\Models\InvestmentOpportunityModel;
use App\Models\InvestmentOpportunityStageHistoryModel;
use App\Models\DeploymentPlanModel;

class PoolManagement extends ResourceController
{
    // Capital Pools
    public function index()
    {
        $model = new CapitalPoolModel();
        return $this->respond($model->findAll());
    }

    public function create()
    {
        $model = new CapitalPoolModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function update($id = null)
    {
        $model = new CapitalPoolModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($model->errors());
    }

    public function show($id = null)
    {
         $model = new CapitalPoolModel();
         $pool = $model->find($id);
         if (!$pool) return $this->failNotFound('Pool not found');
         
         // Fetch related data
         $movementModel = new CapitalPoolMovementModel();
         $mandateModel = new InvestmentMandateModel();
         $pool['movements'] = $movementModel->where('pool_id', $id)->findAll();
         $pool['mandates'] = $mandateModel->where('pool_id', $id)->findAll();
         
         return $this->respond($pool);
    }
    
    // Mandates
    public function addMandate($poolId)
    {
        $model = new InvestmentMandateModel();
        $data = $this->request->getJSON(true);
        $data['pool_id'] = $poolId;
        
        if ($model->insert($data)) {
             return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    // Investment Opportunities
    public function opportunities()
    {
        $model = new InvestmentOpportunityModel();
        return $this->respond($model->findAll());
    }
    
    public function showOpportunity($id)
    {
         $model = new InvestmentOpportunityModel();
         $opp = $model->find($id);
         if (!$opp) return $this->failNotFound('Opportunity not found');
         
         $historyModel = new InvestmentOpportunityStageHistoryModel();
         $deploymentModel = new DeploymentPlanModel();
         
         $opp['stage_history'] = $historyModel->where('investment_opportunity_id', $id)->findAll();
         $opp['deployment_plans'] = $deploymentModel->where('investment_opportunity_id', $id)->findAll();
         
         return $this->respond($opp);
    }

    public function createOpportunity()
    {
        $model = new InvestmentOpportunityModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }
    
    public function updateOpportunity($id)
    {
        $model = new InvestmentOpportunityModel();
        $data = $this->request->getJSON(true);
        
        // If stage changed, record history (simple implementation)
        $current = $model->find($id);
        if ($current && isset($data['stage']) && $data['stage'] !== $current['stage']) {
             $historyModel = new InvestmentOpportunityStageHistoryModel();
             $historyModel->insert([
                 'investment_opportunity_id' => $id,
                 'stage_name' => $current['stage'],
                 'entered_at' => $current['updated_at'] ?? date('Y-m-d H:i:s'), // approx
                 'exited_at' => date('Y-m-d H:i:s'),
                 'notes' => 'Stage changed via API update'
             ]);
        }
        
        if ($model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($model->errors());
    }

    // Deployment Plans
    public function deploymentPlans() 
    {
         $model = new DeploymentPlanModel();
         $plans = $model->select('deployment_plans.*, capital_pools.name as pool_name, investment_opportunities.title as opportunity_title')
                        ->join('capital_pools', 'capital_pools.id = deployment_plans.capital_pool_id')
                        ->join('investment_opportunities', 'investment_opportunities.id = deployment_plans.investment_opportunity_id')
                        ->findAll();
         return $this->respond($plans);
    }
    
    public function createDeploymentPlan()
    {
        $model = new DeploymentPlanModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            // Logic to update pool available amount could go here
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }
}
