<?php

namespace App\Models;

use CodeIgniter\Model;

class BudgetLineModel extends Model
{
    protected $table = 'budget_lines';
    protected $primaryKey = 'id';
    protected $allowedFields = ['budget_id', 'account_id', 'period', 'amount'];
}
