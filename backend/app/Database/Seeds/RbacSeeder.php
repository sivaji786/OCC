<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // 1. Parse roles_json.txt
        $jsonPath = ROOTPATH . '../roles_json.txt';
        if (!file_exists($jsonPath)) {
            echo "roles_json.txt not found at: $jsonPath\n";
            return;
        }

        $jsonContent = file_get_contents($jsonPath);
        $data = json_decode($jsonContent, true);

        if (!$data || !isset($data['companies'])) {
            echo "Invalid JSON structure in roles_json.txt\n";
            return;
        }

        // 2. Seed Company Types
        foreach ($data['companies'] as $company) {
            $companyType = [
                'name' => $company['type'],
                'core_business' => $company['core_business'] ?? null,
                'description' => $company['core_business'] ?? null,
            ];

            $existing = $db->table('company_types')->where('name', $companyType['name'])->get()->getRow();
            if (!$existing) {
                $db->table('company_types')->insert($companyType);
                echo "Created company type: {$companyType['name']}\n";
            }
        }

        // 3. Seed Roles per Company Type
        foreach ($data['companies'] as $company) {
            $companyTypeRow = $db->table('company_types')->where('name', $company['type'])->get()->getRow();
            if (!$companyTypeRow) continue;

            $companyTypeId = $companyTypeRow->id;

            // Define super admin role names (executives/top management)
            $superAdminKeywords = ['CEO', 'CFO', 'CTO', 'COO', 'Managing Director', 'Executive Director', 'Managing Partner'];

            foreach ($company['departments'] as $department) {
                foreach ($department['roles'] as $roleName) {
                    // Check if this role should be super admin
                    $isSuperAdmin = false;
                    foreach ($superAdminKeywords as $keyword) {
                        if (stripos($roleName, $keyword) !== false) {
                            $isSuperAdmin = true;
                            break;
                        }
                    }

                    $roleData = [
                        'name' => $roleName,
                        'description' => "{$roleName} in {$department['name']} department",
                        'company_type_id' => $companyTypeId,
                        'is_super_admin' => $isSuperAdmin ? 1 : 0,
                    ];

                    // Check if role already exists for this company type
                    $existingRole = $db->table('roles')
                        ->where('name', $roleData['name'])
                        ->where('company_type_id', $companyTypeId)
                        ->get()
                        ->getRow();

                    if (!$existingRole) {
                        $db->table('roles')->insert($roleData);
                        echo "Created role: {$roleName} for {$company['type']}" . ($isSuperAdmin ? " (Super Admin)" : "") . "\n";
                    }
                }
            }
        }

        // 4. Create generic system roles (not tied to company type)
        $systemRoles = [
            ['name' => 'System Admin', 'description' => 'Full system access', 'company_type_id' => null, 'is_super_admin' => 1],
            ['name' => 'Viewer', 'description' => 'Read-only access', 'company_type_id' => null, 'is_super_admin' => 0],
        ];

        foreach ($systemRoles as $role) {
            $existing = $db->table('roles')->where('name', $role['name'])->where('company_type_id', null)->get()->getRow();
            if (!$existing) {
                $db->table('roles')->insert($role);
                echo "Created system role: {$role['name']}\n";
            }
        }

        // 5. Define Rights (Mapped to Controller.Method)
        $permissions = [
            'dashboard' => ['index'],
            'projects' => ['index', 'show', 'create', 'update', 'delete', 'getMilestones', 'getRisks', 'getResources', 'getSuppliers'],
            'masterdata' => [
                'getBusinessUnits', 'createBusinessUnit', 'updateBusinessUnit', 'deleteBusinessUnit',
                'getProjectTypes', 'createProjectType', 'updateProjectType', 'deleteProjectType',
                'getSkills', 'createSkill', 'updateSkill', 'deleteSkill',
                'getDepartments', 'createDepartment', 'updateDepartment', 'deleteDepartment',
                'getLocations', 'createLocation', 'updateLocation', 'deleteLocation',
                'getSectors', 'createSector', 'updateSector', 'deleteSector',
                'getRiskCategories', 'createRiskCategory', 'updateRiskCategory', 'deleteRiskCategory',
                'getCurrencies', 'createCurrency', 'updateCurrency', 'deleteCurrency',
            ],
            'milestones' => ['index', 'show', 'create', 'update', 'delete'],
            'tasks' => ['index', 'show', 'create', 'update', 'delete'],
            'opportunities' => ['index', 'show', 'create', 'update', 'delete', 'evaluate', 'getScores', 'getStageHistory', 'getFeasibility', 'saveFeasibility'],
            'scoring' => ['index', 'create', 'update', 'delete', 'getCriteria', 'addCriteria', 'deleteCriteria'],
            'investments' => ['index', 'show', 'create', 'update', 'delete', 'getDocuments', 'addDocument', 'getDueDiligence', 'addDueDiligence', 'getFinancials', 'addFinancialRecord', 'addFinancialScenario', 'getExitStrategy', 'updateExitStrategy'],
            'resources' => ['index', 'show', 'create', 'update', 'delete', 'available', 'allocate'],
            'fms' => ['getAccounts', 'createAccount', 'updateAccount', 'deleteAccount', 'getJournals', 'createJournal', 'postJournal'],
            'budgeting' => ['getBudgets', 'getBudget', 'createBudget', 'getForecasts', 'getForecast', 'createForecast', 'generateRollingForecast', 'copyBudget', 'copyForecast'],
            'treasury' => ['getBankAccounts', 'createBankAccount', 'getCashMovements', 'getCashPosition'],
            'revenue' => ['getContracts', 'getContract', 'createContract', 'getInvoices', 'getInvoice', 'downloadInvoice', 'updateInvoiceStatus', 'createInvoice'],
            'cost' => ['getCostCenters', 'createCostCenter', 'getExpenses', 'createExpense', 'getProcurementRequests', 'createProcurementRequest', 'updateProcurementRequestStatus'],
            'reports' => ['getProjectProfitability', 'getDepartmentSpend', 'budgetVariance', 'cashFlow', 'investmentPerformance', 'resourceUtilization', 'capitalAllocation', 'financialStatements', 'export'],
            'notifications' => ['index', 'unreadCount', 'markAsRead', 'markAllAsRead', 'delete', 'getPreferences', 'updatePreferences'],
            'auditlogs' => ['index', 'entityLogs', 'userLogs', 'export'],
            'capitalmanagement' => ['index', 'show', 'create', 'update', 'delete', 'addWorkflowStep', 'allocation', 'performance', 'changeStatus', 'statusHistory', 'allowedStatuses'],
            'poolmanagement' => ['index', 'create', 'show', 'update', 'addMandate', 'opportunities', 'createOpportunity', 'showOpportunity', 'updateOpportunity', 'deploymentPlans', 'createDeploymentPlan'],
            'assetcontrol' => ['index', 'create', 'show', 'update', 'addLifecycleEvent', 'createDepreciationSchedule', 'getDepreciationEntries', 'addMaintenanceSchedule'],
            'portfoliomanagement' => ['index', 'create', 'show', 'update', 'addAsset', 'addValuation', 'addRiskExposure'],
            'settings' => [
                'getCompanyTypes', 'getCurrentCompanyType', 'setCompanyType', 'getRolesByCompanyType',
                'getUsers', 'createUser', 'updateUser', 'deleteUser', 'getUserRoles', 'assignRoleToUser', 'removeRoleFromUser',
                'getRoles', 'createRole', 'updateRole', 'deleteRole', 'getRoleRights', 'assignRightToRole', 'removeRightFromRole',
                'getRights', 'createRight', 'updateRight', 'deleteRight'
            ],
        ];

        // Flatten permissions
        $rightsData = [];
        foreach ($permissions as $module => $methods) {
            foreach ($methods as $method) {
                $name = strtolower($module . '.' . $method);
                $rightsData[] = [
                    'name' => $name,
                    'module' => $module,
                    'description' => "Access to $method in $module"
                ];
            }
        }

        // Insert Rights
        foreach ($rightsData as $right) {
            $existing = $db->table('rights')->where('name', $right['name'])->get()->getRow();
            if (!$existing) {
                $db->table('rights')->insert($right);
            }
        }
        echo "Rights seeded successfully\n";

        // 6. Assign Rights to Non-Super-Admin Roles
        // Super Admin roles don't need explicit rights (handled in filter)
        // For demonstration, assign all rights to System Admin and read-only rights to Viewer

        $systemAdminRole = $db->table('roles')->where('name', 'System Admin')->get()->getRow();
        $viewerRole = $db->table('roles')->where('name', 'Viewer')->get()->getRow();
        $allRights = $db->table('rights')->get()->getResult();

        // System Admin gets ALL rights
        if ($systemAdminRole) {
            foreach ($allRights as $right) {
                $exists = $db->table('role_rights')->where(['role_id' => $systemAdminRole->id, 'right_id' => $right->id])->countAllResults();
                if (!$exists) {
                    $db->table('role_rights')->insert(['role_id' => $systemAdminRole->id, 'right_id' => $right->id]);
                }
            }
            echo "Assigned all rights to System Admin\n";
        }

        // Viewer gets only read rights
        if ($viewerRole) {
            foreach ($allRights as $right) {
                if (strpos($right->name, 'get') !== false || strpos($right->name, 'index') !== false || strpos($right->name, 'show') !== false) {
                    $exists = $db->table('role_rights')->where(['role_id' => $viewerRole->id, 'right_id' => $right->id])->countAllResults();
                    if (!$exists) {
                        $db->table('role_rights')->insert(['role_id' => $viewerRole->id, 'right_id' => $right->id]);
                    }
                }
            }
            echo "Assigned read-only rights to Viewer\n";
        }

        echo "RBAC seeding completed successfully!\n";
    }
}
