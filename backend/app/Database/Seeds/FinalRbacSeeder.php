<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FinalRbacSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // New Permissions for Phase 4 and 5
        $newPermissions = [
            // Phase 4: Partnership & Collaboration
            'partners' => ['index', 'show', 'create', 'update', 'delete', 'updateScore'],
            'agreements' => ['index', 'create', 'update', 'calculateShare'],
            'stakeholders' => ['index', 'show', 'create', 'update', 'delete', 'matrix'],
            'chat' => ['index', 'create', 'post'], // Generic chat permissions

            // Phase 5: Project Execution
            // 'tasks' is already in RbacSeeder, adding specific extra rights if needed, or relying on 'update'
            'tasks' => ['assign', 'updateStatus'], 
            'wbs' => ['index', 'show', 'create', 'update', 'delete', 'tree'],
            'timesheets' => ['index', 'show', 'create', 'update', 'delete', 'bulkApprove'],
            'project_documents' => ['index', 'show', 'create', 'update', 'delete', 'upload', 'approve'],
            'change_requests' => ['index', 'show', 'create', 'update', 'delete', 'assess', 'approve'],

            // Phase 5: Operations
            'operations' => ['index', 'create', 'update', 'delete'], // SOPs
            'performance' => ['index', 'create', 'update', 'delete'], // KPIs
            'risks' => ['index', 'create', 'update', 'delete', 'heatmap'],

            // Phase 5: Supply Chain
            'procurement' => ['index', 'create', 'update', 'receive'], // POs
            'inventory' => ['index', 'create', 'update', 'adjust'],
        ];

        $rightsBuilder = $db->table('rights');
        $roleRightsBuilder = $db->table('role_rights');

        // 1. Insert Rights
        foreach ($newPermissions as $module => $methods) {
            foreach ($methods as $method) {
                // Determine full name
                // If the module is 'agreements', in routes it's 'partnerships/agreements'. 
                // But typically permission name is 'module.method'. I'll stick to that.
                // Routes filter usually checks 'module.method' pattern if auto-routed, 
                // OR the controller explicitly checks permission.
                // CodeIgniter RBAC implementations usually check strict strings.
                
                // I'll create 'module.method' format.
                $permissionName = strtolower($module . '.' . $method);
                
                $existing = $rightsBuilder->where('name', $permissionName)->countAllResults();
                if ($existing == 0) {
                    $rightsBuilder->insert([
                        'name' => $permissionName,
                        'module' => $module,
                        'description' => "Access to $method in $module"
                    ]);
                    echo "Added permission: $permissionName\n";
                }
            }
        }

        // 2. Assign to System Admin (All Rights)
        $systemAdmin = $db->table('roles')->where('name', 'System Admin')->get()->getRow();
        if ($systemAdmin) {
            $allRights = $rightsBuilder->get()->getResult();
            foreach ($allRights as $right) {
                $exists = $roleRightsBuilder->where(['role_id' => $systemAdmin->id, 'right_id' => $right->id])->countAllResults();
                if ($exists == 0) {
                    $roleRightsBuilder->insert([
                        'role_id' => $systemAdmin->id,
                        'right_id' => $right->id
                    ]);
                }
            }
            echo "Assigned all rights to System Admin.\n";
        }

        // 3. Assign Read Rights to Viewer
        $viewer = $db->table('roles')->where('name', 'Viewer')->get()->getRow();
        if ($viewer) {
            $allRights = $rightsBuilder->get()->getResult();
            foreach ($allRights as $right) {
                if (strpos($right->name, '.index') !== false || 
                    strpos($right->name, '.show') !== false || 
                    strpos($right->name, '.tree') !== false ||
                    strpos($right->name, '.matrix') !== false ||
                    strpos($right->name, '.heatmap') !== false ||
                    strpos($right->name, 'get') !== false) {
                    
                    $exists = $roleRightsBuilder->where(['role_id' => $viewer->id, 'right_id' => $right->id])->countAllResults();
                    if ($exists == 0) {
                        $roleRightsBuilder->insert([
                            'role_id' => $viewer->id,
                            'right_id' => $right->id
                        ]);
                    }
                }
            }
            echo "Assigned read-only rights to Viewer.\n";
        }
        
        echo "Final RBAC Seeding Completed.\n";
    }
}
