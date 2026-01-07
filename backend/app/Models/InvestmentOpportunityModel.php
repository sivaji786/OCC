<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentOpportunityModel extends Model
{
    protected $table            = 'investment_opportunities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title', 'description', 'origin_source', 'stage', 
        'estimated_investment_amount', 'currency', 
        'related_project_id', 'related_external_deal_id', 
        'risk_rating', 'fit_with_mandate_score'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'title'                       => 'required|max_length[255]',
        'stage'                       => 'required|in_list[InitialScreening,DueDiligence,TermSheet,Closing,PostInvestment]',
        'estimated_investment_amount' => 'numeric',
        'currency'                    => 'required|max_length[3]',
    ];
}
