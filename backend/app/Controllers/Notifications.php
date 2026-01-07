<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Services\NotificationService;
use App\Models\NotificationModel;
use App\Models\NotificationPreferenceModel;

class Notifications extends ResourceController
{
    protected $format = 'json';
    protected $notificationService;
    protected $notificationModel;
    protected $preferenceModel;

    public function __construct()
    {
        $this->notificationService = new NotificationService();
        $this->notificationModel = new NotificationModel();
        $this->preferenceModel = new NotificationPreferenceModel();
    }

    /**
     * Get notifications for current user
     */
    public function index()
    {
        $userId = $this->getUserId();
        $limit = $this->request->getGet('limit') ?? 20;
        $unreadOnly = $this->request->getGet('unread_only') === 'true';

        $builder = $this->notificationModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit);

        if ($unreadOnly) {
            $builder->where('is_read', false);
        }

        $notifications = $builder->findAll();

        return $this->respond($notifications);
    }

    /**
     * Get unread count
     */
    public function unreadCount()
    {
        $userId = $this->getUserId();
        $count = $this->notificationService->getUnreadCount($userId);

        return $this->respond(['count' => $count]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $userId = $this->getUserId();
        
        if ($this->notificationService->markAsRead($id, $userId)) {
            return $this->respond(['message' => 'Notification marked as read']);
        }

        return $this->failNotFound('Notification not found');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $userId = $this->getUserId();
        $this->notificationService->markAllAsRead($userId);

        return $this->respond(['message' => 'All notifications marked as read']);
    }

    /**
     * Delete notification
     */
    public function delete($id = null)
    {
        $userId = $this->getUserId();
        $notification = $this->notificationModel->find($id);

        if (!$notification || $notification['user_id'] != $userId) {
            return $this->failNotFound('Notification not found');
        }

        $this->notificationModel->delete($id);
        return $this->respondDeleted(['message' => 'Notification deleted']);
    }

    /**
     * Get notification preferences
     */
    public function getPreferences()
    {
        $userId = $this->getUserId();
        $preferences = $this->preferenceModel
            ->where('user_id', $userId)
            ->findAll();

        // Return default preferences if none set
        if (empty($preferences)) {
            $categories = ['approval', 'deadline', 'status_change', 'system', 'budget_alert'];
            $preferences = array_map(function($category) use ($userId) {
                return [
                    'user_id' => $userId,
                    'category' => $category,
                    'in_app_enabled' => true,
                    'email_enabled' => true,
                ];
            }, $categories);
        }

        return $this->respond($preferences);
    }

    /**
     * Update notification preferences
     */
    public function updatePreferences()
    {
        $userId = $this->getUserId();
        $data = $this->request->getJSON(true);

        foreach ($data as $preference) {
            $existing = $this->preferenceModel
                ->where('user_id', $userId)
                ->where('category', $preference['category'])
                ->first();

            if ($existing) {
                $this->preferenceModel->update($existing['id'], [
                    'in_app_enabled' => $preference['in_app_enabled'],
                    'email_enabled' => $preference['email_enabled'],
                ]);
            } else {
                $this->preferenceModel->insert([
                    'user_id' => $userId,
                    'category' => $preference['category'],
                    'in_app_enabled' => $preference['in_app_enabled'],
                    'email_enabled' => $preference['email_enabled'],
                ]);
            }
        }

        return $this->respond(['message' => 'Preferences updated successfully']);
    }

    /**
     * Get current user ID from JWT token
     */
    protected function getUserId()
    {
        // TODO: Extract from JWT token
        // For now, return hardcoded value
        return 1;
    }
}
