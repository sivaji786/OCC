<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PhaseFiveRbacSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Define new permissions for Phase 5
        $permissions = [
            // Project Execution
            ['name' => 'wbs.view', 'description' => 'View WBS'],
            ['name' => 'wbs.manage', 'description' => 'Manage WBS'],
            ['name' => 'tasks.view', 'description' => 'View Tasks'],
            ['name' => 'tasks.manage', 'description' => 'Manage Tasks'],
            ['name' => 'timesheets.view', 'description' => 'View Timesheets'],
            ['name' => 'timesheets.log', 'description' => 'Log Time'],
            ['name' => 'timesheets.approve', 'description' => 'Approve Timesheets'],
            ['name' => 'project_documents.view', 'description' => 'View Project Documents'],
            ['name' => 'project_documents.manage', 'description' => 'Manage Project Documents'],
            ['name' => 'change_requests.view', 'description' => 'View Change Requests'],
            ['name' => 'change_requests.submit', 'description' => 'Submit Change Requests'],
            ['name' => 'change_requests.assess', 'description' => 'Assess Change Requests'],
            ['name' => 'change_requests.approve', 'description' => 'Approve Change Requests'],

            // Operations
            ['name' => 'sops.view', 'description' => 'View SOPs'],
            ['name' => 'sops.manage', 'description' => 'Manage SOPs'],
            ['name' => 'kpis.view', 'description' => 'View KPIs'],
            ['name' => 'kpis.manage', 'description' => 'Manage KPIs'],
            ['name' => 'risks.view', 'description' => 'View Risks'],
            ['name' => 'risks.manage', 'description' => 'Manage Risks'],
            ['name' => 'workflows.execute', 'description' => 'Execute Workflows'],

            // Supply Chain
            ['name' => 'procurement.view', 'description' => 'View POs and Contracts'],
            ['name' => 'procurement.manage', 'description' => 'Manage POs and Contracts'],
            ['name' => 'inventory.view', 'description' => 'View Inventory'],
            ['name' => 'inventory.manage', 'description' => 'Manage Inventory'],
        ];

        // Insert Permissions
        $builder = $db->table('rbac_permissions');
        foreach ($permissions as $perm) {
            // Check if exists
            if ($builder->where('name', $perm['name'])->countAllResults() == 0) {
                $builder->insert($perm);
                echo "Inserted permission: {$perm['name']}\n";
            }
        }

        // 2. Assign to Roles
        // Fetch Role IDs
        $adminRole = $db->table('rbac_roles')->where('name', 'Admin')->get()->getRow();
        $managerRole = $db->table('rbac_roles')->where('name', 'Manager')->get()->getRow();
        $staffRole = $db->table('rbac_roles')->where('name', 'Staff')->get()->getRow(); // Assuming Staff role exists

        // Generic assignments
        $rolePermsBuilder = $db->table('rbac_role_permissions');

        // Helper function
        $assign = function($roleId, $permName) use ($db, $rolePermsBuilder) {
            $perm = $db->table('rbac_permissions')->where('name', $permName)->get()->getRow();
            if ($perm && $roleId) {
                if ($rolePermsBuilder->where('role_id', $roleId)->where('permission_id', $perm->id)->countAllResults() == 0) {
                    $rolePermsBuilder->insert([
                        'role_id' => $roleId,
                        'permission_id' => $perm->id
                    ]);
                    echo "Assigned $permName to Role ID $roleId\n";
                }
            }
        };

        // Admin gets everything
        foreach ($permissions as $perm) {
            $assign($adminRole->id, $perm['name']);
        }

        // Manager gets manage rights usually, or at least view + submit
        $managerPerms = [
            'wbs.view', 'wbs.manage', 'tasks.view', 'tasks.manage', 
            'timesheets.view', 'timesheets.log', 'timesheets.approve',
            'project_documents.view', 'project_documents.manage',
            'change_requests.view', 'change_requests.submit', 'change_requests.assess',
            'sops.view', 'sops.manage', 'kpis.view', 'kpis.manage', 'risks.view', 'risks.manage',
            'procurement.view', 'procurement.manage', 'inventory.view', 'inventory.manage'
        ];
        if ($managerRole) {
            foreach ($managerPerms as $p) $assign($managerRole->id, $p);
        }

        // Staff gets view and submit/log rights
        $staffPerms = [
            'wbs.view', 'tasks.view', 'timesheets.log',
            'project_documents.view', 'change_requests.view', 'change_requests.submit',
            'sops.view', 'workflows.execute', 'inventory.view'
        ];
        if ($staffRole) {
            foreach ($staffPerms as $p) $assign($staffRole->id, $p);
        }
    }
}
