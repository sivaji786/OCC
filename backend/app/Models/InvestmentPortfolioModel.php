<?php

namespace App\Models;

use CodeIgniter\Model;

class InvestmentPortfolioModel extends Model
{
    protected $table            = 'investment_portfolios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'description', 'manager_id', 'strategy', 
        'benchmark', 'base_currency', 'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'name'            => 'required|max_length[255]',
        'strategy'        => 'required|max_length[100]',
        'status'          => 'required|in_list[Active,Closed,Rebalancing]',
    ];
}
