<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\OpportunityModel;
use CodeIgniter\RESTful\ResourceController;

class Opportunities extends ResourceController
{
    protected $modelName = 'App\Models\OpportunityModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->findAll();
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if (!$data) return $this->failNotFound();
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        // Set default stage and entered_at if not present
        if (!isset($data['stage'])) $data['stage'] = 'Prospect';
        
        if ($id = $this->model->insert($data)) {
            // Log stage history
            $historyModel = new \App\Models\StageHistoryModel();
            $historyModel->insert([
                'opportunity_id' => $id,
                'stage_name' => $data['stage'],
                'entered_at' => date('Y-m-d H:i:s'),
                'changed_by' => 1 // TODO: Get from Auth
            ]);
            return $this->respondCreated($data);
        }
        return $this->fail($this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true);
        $opportunity = $this->model->find($id);
        
        if (!$opportunity) return $this->failNotFound();

        // Check for stage change
        if (isset($data['stage']) && $data['stage'] !== $opportunity['stage']) {
            $historyModel = new \App\Models\StageHistoryModel();
            
            // Close previous stage
            $historyModel->where('opportunity_id', $id)
                         ->where('stage_name', $opportunity['stage'])
                         ->where('exited_at', null)
                         ->set(['exited_at' => date('Y-m-d H:i:s')])
                         ->update();

            // Open new stage
            $historyModel->insert([
                'opportunity_id' => $id,
                'stage_name' => $data['stage'],
                'entered_at' => date('Y-m-d H:i:s'),
                'changed_by' => 1 // TODO: Get from Auth
            ]);
        }

        if ($this->model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($this->model->errors());
    }

    public function evaluate($id = null)
    {
        $data = $this->request->getJSON(true);
        // Expected: { scoring_model_id: 1, criteria_scores: [ {criteria_id: 1, score: 5}, ... ] }
        
        if (!isset($data['scoring_model_id']) || !isset($data['criteria_scores'])) {
            return $this->failValidationError('Missing scoring model or scores');
        }

        $scoreModel = new \App\Models\OpportunityScoreModel();
        $criteriaScoreModel = new \App\Models\OpportunityCriteriaScoreModel();
        $criteriaModel = new \App\Models\ScoringCriteriaModel();

        // Calculate total score
        $totalScore = 0;
        $criteriaList = $criteriaModel->where('scoring_model_id', $data['scoring_model_id'])->findAll();
        $criteriaMap = [];
        foreach ($criteriaList as $c) $criteriaMap[$c['id']] = $c;

        foreach ($data['criteria_scores'] as $item) {
            $cid = $item['criteria_id'];
            $val = $item['score_value'];
            if (isset($criteriaMap[$cid])) {
                // weight is decimal 0-1 or 0-100? Prompt said (0-1).
                // score_value * weight
                $weight = $criteriaMap[$cid]['weight'];
                $totalScore += ($val * $weight);
            }
        }

        // Save Opportunity Score
        $scoreId = $scoreModel->insert([
            'opportunity_id' => $id,
            'scoring_model_id' => $data['scoring_model_id'],
            'total_score' => $totalScore,
            // Classification could be calc based on ranges, omitting for now
            'classification' => ($totalScore > 80) ? 'High' : (($totalScore > 50) ? 'Medium' : 'Low')
        ]);

        // Save Details
        foreach ($data['criteria_scores'] as $item) {
            $criteriaScoreModel->insert([
                'opportunity_score_id' => $scoreId,
                'criteria_id' => $item['criteria_id'],
                'score_value' => $item['score_value']
            ]);
        }

        return $this->respond(['total_score' => $totalScore, 'classification' => 'Calculated']);
    }

    public function getScores($id = null)
    {
        $scoreModel = new \App\Models\OpportunityScoreModel();
        $data = $scoreModel->where('opportunity_id', $id)->findAll();
        return $this->respond($data);
    }

    public function getStageHistory($id = null)
    {
        $historyModel = new \App\Models\StageHistoryModel();
        $data = $historyModel->where('opportunity_id', $id)->orderBy('entered_at', 'ASC')->findAll();
        return $this->respond($data);
    }
}
