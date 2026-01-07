<?php

namespace App\Services;

class WorkflowService
{
    /**
     * Determine initial status based on amount and context.
     * Simple Rule: Expenses > 5000 require "Pending Approval".
     * Otherwise "Approved" (auto-approval).
     */
    public function getInitialExpenseStatus($amount, $category)
    {
        // High value check
        if ($amount > 5000) {
            return 'Pending Approval';
        }
        
        // Category check (e.g., Travel always needs approval?)
        if ($category === 'Travel' && $amount > 1000) {
            return 'Pending Approval';
        }

        return 'Approved'; // Auto-approve low value
    }

    /**
     * Check if user can approve
     * For Phase 2: Any "Manager" or "Admin" role can approve.
     */
    public function canApprove($user, $expenseAmount)
    {
        // Mock role check
        // In real app, check $user->role or permissions
        return true; 
    }
}
