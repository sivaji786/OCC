<?php

namespace App\Services;

use App\Models\NotificationModel;
use App\Models\NotificationPreferenceModel;
use App\Models\EmailQueueModel;
use App\Models\UserModel;

class NotificationService
{
    protected $notificationModel;
    protected $preferenceModel;
    protected $emailQueueModel;
    protected $userModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
        $this->preferenceModel = new NotificationPreferenceModel();
        $this->emailQueueModel = new EmailQueueModel();
        $this->userModel = new UserModel();
    }

    /**
     * Send notification to a single user
     */
    public function send($userId, $type, $category, $title, $message, $data = null, $link = null)
    {
        // Check user preferences
        $preference = $this->preferenceModel
            ->where('user_id', $userId)
            ->where('category', $category)
            ->first();

        // Default to enabled if no preference set
        $inAppEnabled = $preference ? $preference['in_app_enabled'] : true;
        $emailEnabled = $preference ? $preference['email_enabled'] : true;

        // Create in-app notification if enabled
        if ($inAppEnabled) {
            $this->notificationModel->insert([
                'user_id' => $userId,
                'type' => $type,
                'category' => $category,
                'title' => $title,
                'message' => $message,
                'data' => $data ? json_encode($data) : null,
                'link' => $link,
                'is_read' => false,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // Queue email if enabled
        if ($emailEnabled) {
            $user = $this->userModel->find($userId);
            if ($user && !empty($user['email'])) {
                $this->queueEmail(
                    $user['email'],
                    $title,
                    $message,
                    'notification',
                    ['title' => $title, 'message' => $message, 'link' => $link]
                );
            }
        }

        return true;
    }

    /**
     * Send notification to multiple users
     */
    public function sendToMultiple($userIds, $type, $category, $title, $message, $data = null, $link = null)
    {
        foreach ($userIds as $userId) {
            $this->send($userId, $type, $category, $title, $message, $data, $link);
        }
        return true;
    }

    /**
     * Queue an email for sending
     */
    public function queueEmail($toEmail, $subject, $body, $template = null, $data = null)
    {
        return $this->emailQueueModel->insert([
            'to_email' => $toEmail,
            'subject' => $subject,
            'body' => $body,
            'template' => $template,
            'data' => $data ? json_encode($data) : null,
            'status' => 'pending',
            'attempts' => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Process email queue (should be called by cron job)
     */
    public function processEmailQueue($limit = 10)
    {
        $emails = $this->emailQueueModel
            ->where('status', 'pending')
            ->where('attempts <', 3)
            ->limit($limit)
            ->findAll();

        $email = \Config\Services::email();
        $sent = 0;
        $failed = 0;

        foreach ($emails as $emailData) {
            try {
                $email->setTo($emailData['to_email']);
                $email->setSubject($emailData['subject']);
                
                // Use template if specified
                if ($emailData['template']) {
                    $email->setMessage($this->renderEmailTemplate($emailData['template'], json_decode($emailData['data'], true)));
                } else {
                    $email->setMessage($emailData['body']);
                }

                if ($email->send()) {
                    $this->emailQueueModel->update($emailData['id'], [
                        'status' => 'sent',
                        'sent_at' => date('Y-m-d H:i:s'),
                    ]);
                    $sent++;
                } else {
                    throw new \Exception($email->printDebugger(['headers']));
                }
            } catch (\Exception $e) {
                $this->emailQueueModel->update($emailData['id'], [
                    'attempts' => $emailData['attempts'] + 1,
                    'status' => $emailData['attempts'] + 1 >= 3 ? 'failed' : 'pending',
                ]);
                $failed++;
                log_message('error', 'Email sending failed: ' . $e->getMessage());
            }
        }

        return ['sent' => $sent, 'failed' => $failed];
    }

    /**
     * Render email template
     */
    protected function renderEmailTemplate($template, $data)
    {
        $templates = [
            'notification' => "
                <h2>{$data['title']}</h2>
                <p>{$data['message']}</p>
                " . ($data['link'] ? "<p><a href='{$data['link']}'>View Details</a></p>" : "") . "
            ",
            'approval_request' => "
                <h2>Approval Request</h2>
                <p>{$data['message']}</p>
                <p><a href='{$data['link']}'>Review and Approve</a></p>
            ",
            'status_change' => "
                <h2>Status Update</h2>
                <p>{$data['message']}</p>
                <p>New Status: <strong>{$data['new_status']}</strong></p>
                " . ($data['link'] ? "<p><a href='{$data['link']}'>View Details</a></p>" : "") . "
            ",
        ];

        return $templates[$template] ?? $data['message'];
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId, $userId)
    {
        $notification = $this->notificationModel->find($notificationId);
        
        if ($notification && $notification['user_id'] == $userId) {
            return $this->notificationModel->update($notificationId, [
                'is_read' => true,
                'read_at' => date('Y-m-d H:i:s'),
            ]);
        }
        
        return false;
    }

    /**
     * Mark all notifications as read for a user
     */
    public function markAllAsRead($userId)
    {
        return $this->notificationModel
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->set(['is_read' => true, 'read_at' => date('Y-m-d H:i:s')])
            ->update();
    }

    /**
     * Get unread count for a user
     */
    public function getUnreadCount($userId)
    {
        return $this->notificationModel
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->countAllResults();
    }

    /**
     * Notify user of workflow assignment
     */
    public function notifyWorkflowAssignment($userId, $workflowType, $workflowId, $stepName)
    {
        return $this->send(
            $userId,
            'info',
            'workflow',
            'New Workflow Assignment',
            "You have been assigned to {$stepName} for {$workflowType} #{$workflowId}",
            ['workflow_type' => $workflowType, 'workflow_id' => $workflowId, 'step' => $stepName],
            "/{$workflowType}/{$workflowId}"
        );
    }

    /**
     * Notify user of approval request
     */
    public function notifyApprovalRequest($approverId, $entityType, $entityId, $requester)
    {
        return $this->send(
            $approverId,
            'warning',
            'approval',
            'Approval Required',
            "{$requester} has requested your approval for {$entityType} #{$entityId}",
            ['entity_type' => $entityType, 'entity_id' => $entityId, 'requester' => $requester],
            "/{$entityType}/{$entityId}"
        );
    }

    /**
     * Notify user of overdue task
     */
    public function notifyTaskOverdue($assigneeId, $taskId, $daysOverdue)
    {
        return $this->send(
            $assigneeId,
            'error',
            'task',
            'Task Overdue',
            "Task #{$taskId} is {$daysOverdue} day(s) overdue",
            ['task_id' => $taskId, 'days_overdue' => $daysOverdue],
            "/tasks/{$taskId}"
        );
    }

    /**
     * Notify user of contract expiry
     */
    public function notifyContractExpiry($ownerId, $contractId, $daysUntilExpiry)
    {
        $urgency = $daysUntilExpiry <= 7 ? 'error' : ($daysUntilExpiry <= 30 ? 'warning' : 'info');
        
        return $this->send(
            $ownerId,
            $urgency,
            'contract',
            'Contract Expiring Soon',
            "Contract #{$contractId} will expire in {$daysUntilExpiry} days",
            ['contract_id' => $contractId, 'days_until_expiry' => $daysUntilExpiry],
            "/revenue/contracts/{$contractId}"
        );
    }

    /**
     * Notify user of license expiry
     */
    public function notifyLicenseExpiry($ownerId, $licenseId, $daysUntilExpiry)
    {
        $urgency = $daysUntilExpiry <= 7 ? 'error' : ($daysUntilExpiry <= 30 ? 'warning' : 'info');
        
        return $this->send(
            $ownerId,
            $urgency,
            'license',
            'License Expiring Soon',
            "License #{$licenseId} will expire in {$daysUntilExpiry} days",
            ['license_id' => $licenseId, 'days_until_expiry' => $daysUntilExpiry],
            "/suppliers/licenses/{$licenseId}"
        );
    }

    /**
     * Notify user of budget threshold breach
     */
    public function notifyBudgetThreshold($managerId, $budgetId, $percentUsed)
    {
        $urgency = $percentUsed >= 90 ? 'error' : ($percentUsed >= 75 ? 'warning' : 'info');
        
        return $this->send(
            $managerId,
            $urgency,
            'budget',
            'Budget Threshold Alert',
            "Budget #{$budgetId} is {$percentUsed}% utilized",
            ['budget_id' => $budgetId, 'percent_used' => $percentUsed],
            "/planning/budgets/{$budgetId}"
        );
    }

    /**
     * Notify user of risk escalation
     */
    public function notifyRiskEscalation($ownerId, $riskId, $newScore)
    {
        $urgency = $newScore >= 15 ? 'error' : ($newScore >= 10 ? 'warning' : 'info');
        
        return $this->send(
            $ownerId,
            $urgency,
            'risk',
            'Risk Score Escalation',
            "Risk #{$riskId} score has increased to {$newScore}",
            ['risk_id' => $riskId, 'new_score' => $newScore],
            "/projects/risks/{$riskId}"
        );
    }

    /**
     * Notify user of maintenance due
     */
    public function notifyMaintenanceDue($ownerId, $assetId, $maintenanceId)
    {
        return $this->send(
            $ownerId,
            'warning',
            'maintenance',
            'Asset Maintenance Due',
            "Maintenance is due for Asset #{$assetId}",
            ['asset_id' => $assetId, 'maintenance_id' => $maintenanceId],
            "/assets/{$assetId}"
        );
    }

    /**
     * Notify user of status change
     */
    public function notifyStatusChange($userId, $entityType, $entityId, $oldStatus, $newStatus)
    {
        return $this->send(
            $userId,
            'info',
            'status_change',
            'Status Updated',
            "{$entityType} #{$entityId} status changed from {$oldStatus} to {$newStatus}",
            ['entity_type' => $entityType, 'entity_id' => $entityId, 'old_status' => $oldStatus, 'new_status' => $newStatus],
            "/{$entityType}/{$entityId}"
        );
    }
}
