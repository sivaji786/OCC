<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\InvestmentPortfolioModel;
use App\Models\PortfolioAssetModel;
use App\Models\AssetValuationRecordModel;
use App\Models\AssetRiskExposureModel;

class PortfolioManagement extends ResourceController
{
    // Portfolios CRUD
    public function index()
    {
        $model = new InvestmentPortfolioModel();
        return $this->respond($model->findAll());
    }

    public function create()
    {
        $model = new InvestmentPortfolioModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function show($id = null)
    {
        $model = new InvestmentPortfolioModel();
        $portfolio = $model->find($id);
        if (!$portfolio) return $this->failNotFound('Portfolio not found');

        // Fetch related data
        $assetModel = new PortfolioAssetModel();
        $riskModel = new AssetRiskExposureModel();
        
        $portfolio['assets'] = $assetModel->where('portfolio_id', $id)->findAll();
        $portfolio['risk_exposures'] = $riskModel->where('portfolio_id', $id)->findAll();

        return $this->respond($portfolio);
    }

    public function update($id = null)
    {
        $model = new InvestmentPortfolioModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($model->errors());
    }

    // Portfolio Assets
    public function addAsset($portfolioId)
    {
        $model = new PortfolioAssetModel();
        $data = $this->request->getJSON(true);
        $data['portfolio_id'] = $portfolioId;
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }
    
    // Valuation
    public function addValuation($assetId) // Asset ID here refers to PortfolioAsset ID
    {
        $model = new AssetValuationRecordModel();
        $data = $this->request->getJSON(true);
        $data['portfolio_asset_id'] = $assetId;
        
        if ($model->insert($data)) {
            // Optionally update current_value of the asset
            $assetModel = new PortfolioAssetModel();
            $assetModel->update($assetId, ['current_value' => $data['valuation_amount']]);
            
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    // Risk
    public function addRiskExposure($portfolioId)
    {
        $model = new AssetRiskExposureModel();
        $data = $this->request->getJSON(true);
        $data['portfolio_id'] = $portfolioId;
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }
}
