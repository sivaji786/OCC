<?php

namespace App\Models;

use CodeIgniter\Model;

class OperationalRiskModel extends Model
{
    protected $table            = 'operational_risks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'risk_code', 'category', 'description', 'likelihood', 'impact', 'risk_score',
        'owner_id', 'mitigation_plan', 'status'
    ];
    protected $useTimestamps = true;
    protected $beforeInsert = ['calculateRiskScore'];
    protected $beforeUpdate = ['calculateRiskScore'];

    protected function calculateRiskScore(array $data)
    {
        if (isset($data['data']['likelihood']) && isset($data['data']['impact'])) {
            $data['data']['risk_score'] = $data['data']['likelihood'] * $data['data']['impact'];
        }
        return $data;
    }
}
