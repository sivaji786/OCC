<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group('api', function($routes) {
    // CORS preflight catch-all route
    $routes->options('(:any)', function() {
        $response = service('response');
        return $response->setStatusCode(200);
    });

    // Actual API routes
    $routes->post('auth/login', 'Auth::login');
    $routes->post('auth/register', 'Auth::register');
    $routes->get('verify', 'VerifyTables::index');
    $routes->get('check-duplicates', 'DuplicateChecker::index');

    $routes->group('', ['filter' => ['auth', 'rbac']], function($routes) {
        $routes->get('dashboard', 'Dashboard::index');
        
        // Specific project routes MUST come before resource route
        $routes->get('projects/(:num)/milestones', 'Projects::getMilestones/$1');
        $routes->get('projects/(:num)/risks', 'Projects::getRisks/$1');
        $routes->get('projects/(:num)/resources', 'Projects::getResources/$1');
        $routes->get('projects/(:num)/suppliers', 'Projects::getSuppliers/$1');
        
        // Resource route comes after specific routes
        $routes->resource('projects');
        
        // Master Data routes
        $routes->get('master-data/business-units', 'MasterData::getBusinessUnits');
        $routes->post('master-data/business-units', 'MasterData::createBusinessUnit');
        $routes->put('master-data/business-units/(:num)', 'MasterData::updateBusinessUnit/$1');
        $routes->delete('master-data/business-units/(:num)', 'MasterData::deleteBusinessUnit/$1');
        
        $routes->get('master-data/project-types', 'MasterData::getProjectTypes');
        $routes->post('master-data/project-types', 'MasterData::createProjectType');
        $routes->put('master-data/project-types/(:num)', 'MasterData::updateProjectType/$1');
        $routes->delete('master-data/project-types/(:num)', 'MasterData::deleteProjectType/$1');
        
        $routes->get('master-data/skills', 'MasterData::getSkills');
        $routes->post('master-data/skills', 'MasterData::createSkill');
        $routes->put('master-data/skills/(:num)', 'MasterData::updateSkill/$1');
        $routes->delete('master-data/skills/(:num)', 'MasterData::deleteSkill/$1');
        
        $routes->get('master-data/departments', 'MasterData::getDepartments');
        $routes->post('master-data/departments', 'MasterData::createDepartment');
        $routes->put('master-data/departments/(:num)', 'MasterData::updateDepartment/$1');
        $routes->delete('master-data/departments/(:num)', 'MasterData::deleteDepartment/$1');
        
        $routes->get('master-data/locations', 'MasterData::getLocations');
        $routes->post('master-data/locations', 'MasterData::createLocation');
        $routes->put('master-data/locations/(:num)', 'MasterData::updateLocation/$1');
        $routes->delete('master-data/locations/(:num)', 'MasterData::deleteLocation/$1');
        
        $routes->get('master-data/sectors', 'MasterData::getSectors');
        $routes->post('master-data/sectors', 'MasterData::createSector');
        $routes->put('master-data/sectors/(:num)', 'MasterData::updateSector/$1'); // Added
        $routes->delete('master-data/sectors/(:num)', 'MasterData::deleteSector/$1');

        $routes->get('master-data/risk-categories', 'MasterData::getRiskCategories');
        $routes->post('master-data/risk-categories', 'MasterData::createRiskCategory');
        $routes->put('master-data/risk-categories/(:num)', 'MasterData::updateRiskCategory/$1'); // Added
        $routes->delete('master-data/risk-categories/(:num)', 'MasterData::deleteRiskCategory/$1');

        $routes->get('master-data/currencies', 'MasterData::getCurrencies');
        $routes->post('master-data/currencies', 'MasterData::createCurrency');
        $routes->put('master-data/currencies/(:num)', 'MasterData::updateCurrency/$1'); // Added
        $routes->delete('master-data/currencies/(:num)', 'MasterData::deleteCurrency/$1');
        
        // Settings - Company Types
        $routes->get('settings/company-types', 'Settings::getCompanyTypes');
        $routes->get('settings/current-company-type', 'Settings::getCurrentCompanyType');
        $routes->post('settings/company-type', 'Settings::setCompanyType');
        $routes->get('settings/roles/(:num)', 'Settings::getRolesByCompanyType/$1');
        
        // Settings - User Management
        $routes->get('settings/users', 'Settings::getUsers');
        $routes->post('settings/users', 'Settings::createUser');
        $routes->put('settings/users/(:num)', 'Settings::updateUser/$1');
        $routes->delete('settings/users/(:num)', 'Settings::deleteUser/$1');
        $routes->get('settings/users/(:num)/roles', 'Settings::getUserRoles/$1');
        $routes->post('settings/users/(:num)/roles', 'Settings::assignRoleToUser/$1');
        $routes->delete('settings/users/(:num)/roles/(:num)', 'Settings::removeRoleFromUser/$1/$2');
        
        // Settings - Role Management
        $routes->get('settings/roles', 'Settings::getRoles');
        $routes->post('settings/roles', 'Settings::createRole');
        $routes->put('settings/roles/(:num)', 'Settings::updateRole/$1');
        $routes->delete('settings/roles/(:num)', 'Settings::deleteRole/$1');
        $routes->get('settings/roles/(:num)/rights', 'Settings::getRoleRights/$1');
        $routes->post('settings/roles/(:num)/rights', 'Settings::assignRightToRole/$1');
        $routes->delete('settings/roles/(:num)/rights/(:num)', 'Settings::removeRightFromRole/$1/$2');
        
        // Settings - Rights Management
        $routes->get('settings/rights', 'Settings::getRights');
        $routes->post('settings/rights', 'Settings::createRight');
        $routes->put('settings/rights/(:num)', 'Settings::updateRight/$1');
        $routes->delete('settings/rights/(:num)', 'Settings::deleteRight/$1');
        
        $routes->resource('milestones');
        $routes->resource('tasks');
        $routes->resource('opportunities');
        $routes->post('opportunities/(:num)/evaluate', 'Opportunities::evaluate/$1');
        $routes->get('opportunities/(:num)/scores', 'Opportunities::getScores/$1');
        $routes->get('opportunities/(:num)/stage-history', 'Opportunities::getStageHistory/$1');
        $routes->get('opportunities/(:num)/feasibility', 'Opportunities::getFeasibility/$1');
        $routes->post('opportunities/(:num)/feasibility', 'Opportunities::saveFeasibility/$1');

        // Scoring Routes
        $routes->get('master-data/scoring-models', 'Scoring::index');
        $routes->post('master-data/scoring-models', 'Scoring::create');
        $routes->put('master-data/scoring-models/(:num)', 'Scoring::update/$1');
        $routes->delete('master-data/scoring-models/(:num)', 'Scoring::delete/$1');
        
        $routes->get('master-data/scoring-models/(:num)/criteria', 'Scoring::getCriteria/$1');
        $routes->post('master-data/scoring-models/(:num)/criteria', 'Scoring::addCriteria/$1');
        $routes->delete('master-data/scoring-models/(:num)/criteria/(:num)', 'Scoring::deleteCriteria/$2');
        $routes->get('investments/(:num)/documents', 'Investments::getDocuments/$1');
        $routes->post('investments/(:num)/documents', 'Investments::addDocument/$1');

        $routes->get('investments/(:num)/due-diligence', 'Investments::getDueDiligence/$1');
        $routes->post('investments/(:num)/due-diligence', 'Investments::addDueDiligence/$1');

        $routes->get('investments/(:num)/financials', 'Investments::getFinancials/$1');
        $routes->post('investments/(:num)/financial-records', 'Investments::addFinancialRecord/$1');
        $routes->post('investments/(:num)/financial-scenarios', 'Investments::addFinancialScenario/$1');

        $routes->get('investments/(:num)/exit-strategy', 'Investments::getExitStrategy/$1');
        $routes->post('investments/(:num)/exit-strategy', 'Investments::updateExitStrategy/$1');
        $routes->put('investments/(:num)/exit-strategy', 'Investments::updateExitStrategy/$1');

        $routes->resource('investments');
        $routes->resource('resources');
        $routes->get('resources/available', 'Resources::available');
        $routes->post('resources/allocate', 'Resources::allocate');
        
        // --- Financial Command & Control ---
        
        // FMS
        $routes->get('fms/accounts', 'FMS::getAccounts');
        $routes->post('fms/accounts', 'FMS::createAccount');
        $routes->put('fms/accounts/(:num)', 'FMS::updateAccount/$1');
        $routes->delete('fms/accounts/(:num)', 'FMS::deleteAccount/$1');

        $routes->get('fms/journals', 'FMS::getJournals');
        $routes->post('fms/journals', 'FMS::createJournal');
        $routes->post('fms/journals/(:num)/post', 'FMS::postJournal/$1');

        // Planning
        $routes->get('planning/budgets', 'Budgeting::getBudgets');
        $routes->get('planning/budgets/(:num)', 'Budgeting::getBudget/$1');
        $routes->post('planning/budgets', 'Budgeting::createBudget');
        
        $routes->get('planning/forecasts', 'Budgeting::getForecasts');
        $routes->get('planning/forecasts/(:num)', 'Budgeting::getForecast/$1');
        $routes->post('planning/forecasts', 'Budgeting::createForecast');
        $routes->post('planning/forecasts/generate', 'Budgeting::generateRollingForecast');
        $routes->post('planning/budgets/copy', 'Budgeting::copyBudget');
        $routes->post('planning/forecasts/copy', 'Budgeting::copyForecast');
        
        // Treasury
        $routes->get('treasury/bank-accounts', 'Treasury::getBankAccounts');
        $routes->post('treasury/bank-accounts', 'Treasury::createBankAccount');
        $routes->get('treasury/cash-movements', 'Treasury::getCashMovements');
        $routes->get('treasury/cash-position', 'Treasury::getCashPosition');

        // Revenue
        $routes->get('revenue/contracts', 'Revenue::getContracts');
        $routes->get('revenue/contracts/(:num)', 'Revenue::getContract/$1');
        $routes->post('revenue/contracts', 'Revenue::createContract');
        $routes->get('revenue/invoices', 'Revenue::getInvoices');
        $routes->get('revenue/invoices/(:num)', 'Revenue::getInvoice/$1');
        $routes->get('revenue/invoices/(:num)/download', 'Revenue::downloadInvoice/$1');
        $routes->post('revenue/invoices/(:num)/status', 'Revenue::updateInvoiceStatus/$1');
        $routes->post('revenue/invoices', 'Revenue::createInvoice');
        
        // Cost
        $routes->get('cost/cost-centers', 'Cost::getCostCenters');
        $routes->post('cost/cost-centers', 'Cost::createCostCenter');
        $routes->get('cost/expenses', 'Cost::getExpenses');
        $routes->post('cost/expenses', 'Cost::createExpense');
        $routes->get('cost/procurement-requests', 'Cost::getProcurementRequests');
        $routes->post('cost/procurement-requests', 'Cost::createProcurementRequest');
        $routes->post('cost/procurement-requests/(:num)/status', 'Cost::updateProcurementRequestStatus/$1');
        // Reports
        // Reports
        $routes->get('reports/project-profitability', 'Reports::getProjectProfitability');
        $routes->get('reports/department-spend', 'Reports::getDepartmentSpend');
        $routes->get('reports/budget-variance', 'Reports::budgetVariance');
        $routes->get('reports/cash-flow', 'Reports::cashFlow');
        $routes->get('reports/investment-performance', 'Reports::investmentPerformance');
        $routes->get('reports/resource-utilization', 'Reports::resourceUtilization');
        $routes->get('reports/capital-allocation', 'Reports::capitalAllocation');
        $routes->get('reports/financial-statements', 'Reports::financialStatements');
        $routes->get('reports/export', 'Reports::export');


        // Capital Management
        $routes->resource('capital/requests', ['controller' => 'CapitalManagement']);
        $routes->post('capital/requests/(:num)/workflow', 'CapitalManagement::addWorkflowStep/$1');
        $routes->post('capital/requests/(:num)/allocation', 'CapitalManagement::allocation/$1');
        $routes->post('capital/requests/(:num)/status', 'CapitalManagement::changeStatus/$1');
        $routes->get('capital/requests/(:num)/status-history', 'CapitalManagement::statusHistory/$1');
        $routes->get('capital/requests/(:num)/allowed-statuses', 'CapitalManagement::allowedStatuses/$1');
        $routes->get('capital/performance', 'CapitalManagement::performance');

        // Pool Management
        $routes->get('pools', 'PoolManagement::index');
        $routes->post('pools', 'PoolManagement::create');
        $routes->get('pools/(:num)', 'PoolManagement::show/$1');
        $routes->put('pools/(:num)', 'PoolManagement::update/$1');
        $routes->post('pools/(:num)/mandates', 'PoolManagement::addMandate/$1');
        
        $routes->get('investment-opportunities', 'PoolManagement::opportunities');
        $routes->post('investment-opportunities', 'PoolManagement::createOpportunity');
        $routes->get('investment-opportunities/(:num)', 'PoolManagement::showOpportunity/$1');
        $routes->put('investment-opportunities/(:num)', 'PoolManagement::updateOpportunity/$1');
        
        $routes->get('deployment-plans', 'PoolManagement::deploymentPlans');
        $routes->post('deployment-plans', 'PoolManagement::createDeploymentPlan');
    
        // Asset Control
        $routes->get('assets', 'AssetControl::index');
        $routes->post('assets', 'AssetControl::create');
        $routes->get('assets/(:num)', 'AssetControl::show/$1');
        $routes->put('assets/(:num)', 'AssetControl::update/$1');
        $routes->post('assets/(:num)/lifecycle-events', 'AssetControl::addLifecycleEvent/$1');
        $routes->post('assets/(:num)/depreciation-schedule', 'AssetControl::createDepreciationSchedule/$1');
        $routes->get('assets/(:num)/depreciation-entries', 'AssetControl::getDepreciationEntries/$1');
        $routes->post('assets/(:num)/maintenance', 'AssetControl::addMaintenanceSchedule/$1');
        
        // Depreciation Batch Operations
        $routes->post('assets/depreciation/run', 'AssetControl::runBatchDepreciation');
        $routes->post('assets/depreciation/preview', 'AssetControl::previewDepreciation');
        $routes->post('assets/(:num)/depreciation/generate', 'AssetControl::generateDepreciationEntries/$1');
        
        // Revenue - Contract Expiry
        $routes->get('revenue/contracts/expiring', 'Revenue::getExpiringContracts');
        
        // Revenue Recognition
        $routes->get('revenue/recognition/(:num)', 'Revenue::recognizeRevenue/$1'); // Preview
        $routes->post('revenue/recognition/batch', 'Revenue::runBatchRecognition');

        // Capital Allocation
        $routes->get('capital-requests/(:num)/suggest-allocation', 'CapitalManagement::suggestAllocation/$1');
        
        // Overhead Allocation
        $routes->post('cost/allocate-overheads', 'Cost::allocateOverheads');

        // Notifications
        $routes->get('notifications', 'Notifications::index');
        $routes->get('notifications/unread-count', 'Notifications::unreadCount');
        $routes->post('notifications/(:num)/read', 'Notifications::markAsRead/$1');
        $routes->post('notifications/mark-all-read', 'Notifications::markAllAsRead');
        $routes->delete('notifications/(:num)', 'Notifications::delete/$1');
        $routes->get('notifications/preferences', 'Notifications::getPreferences');
        $routes->put('notifications/preferences', 'Notifications::updatePreferences');
        
        // Audit Logs
        $routes->get('audit-logs', 'AuditLogs::index');
        $routes->get('audit-logs/entity/(:segment)/(:num)', 'AuditLogs::entityLogs/$1/$2');
        $routes->get('audit-logs/user/(:num)', 'AuditLogs::userLogs/$1');
        $routes->get('audit-logs/export', 'AuditLogs::export');
        
        // Global Search
        $routes->get('search', 'Search::index');
        $routes->get('search/suggestions', 'Search::suggestions');
    
    // Portfolio Management
    $routes->get('portfolios', 'PortfolioManagement::index');
    $routes->post('portfolios', 'PortfolioManagement::create');
    $routes->get('portfolios/(:num)', 'PortfolioManagement::show/$1');
    $routes->put('portfolios/(:num)', 'PortfolioManagement::update/$1');
    $routes->post('portfolios/(:num)/assets', 'PortfolioManagement::addAsset/$1');
    $routes->post('portfolio-assets/(:num)/valuations', 'PortfolioManagement::addValuation/$1');
    $routes->post('portfolios/(:num)/risk-exposures', 'PortfolioManagement::addRiskExposure/$1');

    // --- Partnership & Collaboration ---
    // Partners
    $routes->resource('partners');
    $routes->post('partners/(:num)/score', 'Partners::updateScore/$1');

    // Agreements
    $routes->get('partnerships/agreements', 'PartnershipAgreements::index');
    $routes->post('partnerships/agreements', 'PartnershipAgreements::create');
    $routes->put('partnerships/agreements/(:num)', 'PartnershipAgreements::update/$1');
    $routes->post('partnerships/agreements/(:num)/share-calc', 'PartnershipAgreements::calculateShare/$1');

    // Chat
    $routes->get('chat/rooms', 'PartnerChat::getRooms');
    $routes->post('chat/rooms', 'PartnerChat::createRoom');
    $routes->get('chat/rooms/(:num)/messages', 'PartnerChat::getMessages/$1');
    $routes->post('chat/rooms/(:num)/messages', 'PartnerChat::sendMessage/$1');

    // Stakeholders
    $routes->resource('stakeholders', ['controller' => 'Stakeholders']);
    $routes->get('stakeholders/matrix', 'Stakeholders::matrix');

    // --- Phase 5: Project Execution ---
    // WBS
    $routes->get('projects/(:num)/wbs', 'WBS::index'); // List WBS for project
    $routes->get('projects/(:num)/wbs-tree', 'WBS::tree/$1'); // Tree view
    $routes->resource('wbs', ['controller' => 'WBS']);

    // Tasks
    $routes->resource('tasks', ['controller' => 'Tasks']);
    $routes->put('tasks/(:num)/assign', 'Tasks::assign/$1');
    $routes->put('tasks/(:num)/status', 'Tasks::updateStatus/$1');

    // Timesheets
    $routes->resource('timesheets', ['controller' => 'Timesheets']);
    $routes->post('timesheets/bulk-approve', 'Timesheets::bulkApprove');

    // Documents
    $routes->resource('project-documents', ['controller' => 'ProjectDocuments']);
    $routes->post('documents/upload', 'ProjectDocuments::upload');
    $routes->post('documents/(:num)/approve', 'ProjectDocuments::approve/$1');

    // Change Requests
    $routes->resource('change-requests', ['controller' => 'ChangeRequests']);
    $routes->post('change-requests/(:num)/assess', 'ChangeRequests::assess/$1');
    $routes->post('change-requests/(:num)/approve', 'ChangeRequests::approve/$1');

    // --- Phase 5: Operations Management ---
    // Operations (SOPs)
    $routes->resource('operations', ['controller' => 'Operations']);
    
    // Performance (KPIs)
    $routes->resource('performance', ['controller' => 'Performance']);

    // Risks
    $routes->resource('risks', ['controller' => 'Risks']);
    $routes->get('risks/heatmap', 'Risks::heatmap');

    // --- Phase 5: Supply Chain & Procurement ---
    // Procurement (POs)
    $routes->resource('procurement', ['controller' => 'Procurement']);
    $routes->post('procurement/(:num)/receive', 'Procurement::receive/$1');

    // Inventory
    $routes->resource('inventory', ['controller' => 'Inventory']);
    $routes->post('inventory/adjust', 'Inventory::adjust');
    });

    // Partner Portal Routes (Separate Auth Mechanism)
    $routes->post('partner/portal/login', 'PartnerPortal::login');
    $routes->get('partner/dashboard', 'PartnerPortal::dashboard');
});
