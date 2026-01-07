<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\OpportunityModel;
use CodeIgniter\RESTful\ResourceController;
use App\Services\NotificationService;

class Opportunities extends ResourceController
{
    protected $modelName = 'App\Models\OpportunityModel';
    protected $format    = 'json';
    protected $notificationService;

    public function __construct()
    {
        $this->notificationService = new NotificationService();
    }

    public function index()
    {
        $page = $this->request->getVar('page') ?? 1;
        $limit = $this->request->getVar('limit') ?? 10;
        $search = $this->request->getVar('search');
        $sortBy = $this->request->getVar('sort_by') ?? 'name';
        $sortOrder = $this->request->getVar('sort_order') ?? 'ASC';

        $model = $this->model;

        if ($search) {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('client_name', $search)
                ->groupEnd();
        }

        $model->orderBy($sortBy, $sortOrder);

        $data = $model->paginate($limit, 'default', $page);
        $pager = $model->pager;

        return $this->respond([
            'data' => $data,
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
        $data = $this->model->find($id);
        if (!$data) return $this->failNotFound();
        return $this->respond($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);
        // Set default stage and entered_at if not present
        if (!isset($data['current_stage'])) $data['current_stage'] = 'prospect';
        
        if ($id = $this->model->insert($data)) {
            // Log stage history
            $historyModel = new \App\Models\StageHistoryModel();
            $historyModel->insert([
                'opportunity_id' => $id,
                'stage_name' => $data['current_stage'],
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
        if (isset($data['current_stage']) && $data['current_stage'] !== $opportunity['current_stage']) {
            $historyModel = new \App\Models\StageHistoryModel();
            
            // Close previous stage
            $historyModel->where('opportunity_id', $id)
                         ->where('stage_name', $opportunity['current_stage'])
                         ->where('exited_at', null)
                         ->set(['exited_at' => date('Y-m-d H:i:s')])
                         ->update();

            // Open new stage
            $historyModel->insert([
                'opportunity_id' => $id,
                'stage_name' => $data['current_stage'],
                'entered_at' => date('Y-m-d H:i:s'),
                'changed_by' => $data['user_id'] ?? 1 // Get from Auth session in real implementation
            ]);

            // Notify Opportunity Owner about Stage Change
            if (isset($opportunity['owner_id'])) {
                $this->notificationService->notifyStatusChange(
                    $opportunity['owner_id'],
                    'opportunity',
                    $id,
                    $opportunity['current_stage'],
                    $data['current_stage']
                );
            }

            // If entering 'Deal Structure' or 'Negotiation', notify Investment Team
            if (in_array($data['current_stage'], ['deal_structure', 'negotiation'])) {
                 // Mock Investment Team Lead ID = 2
                 $this->notificationService->send(
                     2, 
                     'info', 
                     'opportunity', 
                     'Opportunity Advanced', 
                     "Opportunity #{$id} has advanced to {$data['current_stage']}",
                     ['opportunity_id' => $id],
                     "/pipeline/opportunities/{$id}"
                 );
            }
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

    // Feasibility Methods
    public function getFeasibility($id = null)
    {
        $feasibilityModel = new \App\Models\FeasibilityModel();
        $data = $feasibilityModel->where('opportunity_id', $id)->first();
        if (!$data) return $this->respond(null); // Return null if no study exists
        return $this->respond($data);
    }

    public function saveFeasibility($id = null)
    {
        $feasibilityModel = new \App\Models\FeasibilityModel();
        $data = $this->request->getJSON(true);
        $data['opportunity_id'] = $id;

        // Check if exists
        $existing = $feasibilityModel->where('opportunity_id', $id)->first();

        if ($existing) {
            $data['id'] = $existing['id'];
            $data['version_number'] = ($existing['version_number'] ?? 0) + 1;
            if ($feasibilityModel->save($data)) {
                 return $this->respond($data);
            }
        } else {
             $data['version_number'] = 1;
             $data['status'] = 'Draft';
             if ($feasibilityModel->insert($data)) {
                 return $this->respondCreated($data);
             }
        }
        return $this->fail($feasibilityModel->errors());
    }
}
