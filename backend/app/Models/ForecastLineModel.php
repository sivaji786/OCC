<?php

namespace App\Models;

use CodeIgniter\Model;

class ForecastLineModel extends Model
{
    protected $table = 'forecast_lines';
    protected $primaryKey = 'id';
    protected $allowedFields = ['forecast_id', 'account_id', 'period', 'amount', 'scenario_label'];
}
