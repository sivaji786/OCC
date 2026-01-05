<?php

namespace App\Controllers;

use App\Models\ProjectModel;
use App\Models\OpportunityModel;
use App\Models\InvestmentInitiativeModel;
use App\Models\IssueModel;
use CodeIgniter\RESTful\ResourceController;

class Dashboard extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $projectModel = new ProjectModel();
        $opportunityModel = new OpportunityModel();
        $investmentModel = new InvestmentInitiativeModel();
        $issueModel = new IssueModel();

        $stats = [
            'active_projects' => $projectModel->where('status', 'In Progress')->countAllResults(),
            'pipeline_value' => $opportunityModel->selectSum('estimated_value')->get()->getRow()->estimated_value ?? 0,
            'total_investments' => $investmentModel->countAllResults(),
            'open_issues' => $issueModel->where('status', 'Open')->countAllResults(),
            'recent_projects' => $projectModel->orderBy('updated_at', 'DESC')->limit(5)->find(),
        ];

        // Format pipeline value
        if ($stats['pipeline_value'] >= 1000000) {
            $stats['pipeline_label'] = '$' . number_format($stats['pipeline_value'] / 1000000, 1) . 'M';
        } else {
            $stats['pipeline_label'] = '$' . number_format($stats['pipeline_value'] / 1000, 0) . 'K';
        }

        return $this->respond($stats);
    }
}
