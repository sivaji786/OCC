<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Services\AuditService;

class AuditLogs extends ResourceController
{
    protected $format = 'json';
    protected $auditService;

    public function __construct()
    {
        $this->auditService = new AuditService();
    }

    /**
     * Get audit logs with filters
     */
    public function index()
    {
        $filters = [
            'user_id' => $this->request->getGet('user_id'),
            'entity_type' => $this->request->getGet('entity_type'),
            'entity_id' => $this->request->getGet('entity_id'),
            'action' => $this->request->getGet('action'),
            'start_date' => $this->request->getGet('start_date'),
            'end_date' => $this->request->getGet('end_date'),
            'limit' => $this->request->getGet('limit') ?? 50,
            'offset' => $this->request->getGet('offset') ?? 0,
        ];

        $logs = $this->auditService->getLogs($filters);
        
        return $this->respond($logs);
    }

    /**
     * Get audit logs for a specific entity
     */
    public function entityLogs($entityType, $entityId)
    {
        $logs = $this->auditService->getEntityLogs($entityType, $entityId);
        
        return $this->respond($logs);
    }

    /**
     * Get audit logs for a specific user
     */
    public function userLogs($userId)
    {
        $logs = $this->auditService->getUserLogs($userId);
        
        return $this->respond($logs);
    }

    /**
     * Export audit logs
     */
    public function export()
    {
        $filters = [
            'user_id' => $this->request->getGet('user_id'),
            'entity_type' => $this->request->getGet('entity_type'),
            'start_date' => $this->request->getGet('start_date'),
            'end_date' => $this->request->getGet('end_date'),
            'limit' => 10000, // Max export limit
        ];

        $logs = $this->auditService->getLogs($filters);
        
        // TODO: Implement CSV export
        return $this->respond([
            'message' => 'Export functionality coming soon',
            'count' => count($logs),
        ]);
    }
}
