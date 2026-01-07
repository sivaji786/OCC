<?php

namespace App\Services;

use App\Models\AuditLogModel;
use App\Models\UserModel;

class AuditService
{
    protected $auditLogModel;
    protected $userModel;

    public function __construct()
    {
        $this->auditLogModel = new AuditLogModel();
        $this->userModel = new UserModel();
    }

    /**
     * Log an audit entry
     */
    public function log($action, $entityType, $entityId = null, $oldValues = null, $newValues = null, $userId = null)
    {
        $request = \Config\Services::request();
        
        return $this->auditLogModel->insert([
            'user_id' => $userId ?? $this->getCurrentUserId(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values' => $oldValues ? json_encode($oldValues) : null,
            'new_values' => $newValues ? json_encode($newValues) : null,
            'ip_address' => $request->getIPAddress(),
            'user_agent' => $request->getUserAgent()->getAgentString(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Log login event
     */
    public function logLogin($userId, $success = true)
    {
        return $this->log(
            $success ? 'login_success' : 'login_failed',
            'auth',
            $userId,
            null,
            ['success' => $success],
            $userId
        );
    }

    /**
     * Log logout event
     */
    public function logLogout($userId)
    {
        return $this->log(
            'logout',
            'auth',
            $userId,
            null,
            null,
            $userId
        );
    }

    /**
     * Log failed login attempt
     */
    public function logFailedAttempt($email, $reason)
    {
        return $this->log(
            'login_failed',
            'auth',
            null,
            null,
            ['email' => $email, 'reason' => $reason]
        );
    }

    /**
     * Get audit logs with filters
     */
    public function getLogs($filters = [])
    {
        $builder = $this->auditLogModel->builder();
        
        // Join with users table to get user names
        $builder->select('audit_logs.*, CONCAT(users.first_name, " ", users.last_name) as user_name')
                ->join('users', 'users.id = audit_logs.user_id', 'left');

        // Apply filters
        if (!empty($filters['user_id'])) {
            $builder->where('audit_logs.user_id', $filters['user_id']);
        }

        if (!empty($filters['entity_type'])) {
            $builder->where('audit_logs.entity_type', $filters['entity_type']);
        }

        if (!empty($filters['entity_id'])) {
            $builder->where('audit_logs.entity_id', $filters['entity_id']);
        }

        if (!empty($filters['action'])) {
            $builder->where('audit_logs.action', $filters['action']);
        }

        if (!empty($filters['start_date'])) {
            $builder->where('audit_logs.created_at >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('audit_logs.created_at <=', $filters['end_date']);
        }

        $limit = $filters['limit'] ?? 50;
        $offset = $filters['offset'] ?? 0;

        return $builder->orderBy('audit_logs.created_at', 'DESC')
                       ->limit($limit, $offset)
                       ->get()
                       ->getResultArray();
    }

    /**
     * Get audit logs for a specific entity
     */
    public function getEntityLogs($entityType, $entityId)
    {
        return $this->getLogs([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
        ]);
    }

    /**
     * Get audit logs for a specific user
     */
    public function getUserLogs($userId)
    {
        return $this->getLogs(['user_id' => $userId]);
    }

    /**
     * Get current user ID (from JWT or session)
     */
    protected function getCurrentUserId()
    {
        // TODO: Extract from JWT token
        // For now, return hardcoded value
        return 1;
    }

    /**
     * Format changes for display
     */
    public function formatChanges($oldValues, $newValues)
    {
        $old = json_decode($oldValues, true) ?? [];
        $new = json_decode($newValues, true) ?? [];
        
        $changes = [];
        
        foreach ($new as $key => $value) {
            if (!isset($old[$key]) || $old[$key] !== $value) {
                $changes[] = [
                    'field' => $key,
                    'old' => $old[$key] ?? null,
                    'new' => $value,
                ];
            }
        }
        
        return $changes;
    }
}
