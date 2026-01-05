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

    $routes->group('', ['filter' => 'auth'], function($routes) {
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
        
        $routes->resource('milestones');
        $routes->resource('tasks');
        $routes->resource('opportunities');
        $routes->post('opportunities/(:num)/evaluate', 'Opportunities::evaluate/$1');
        $routes->get('opportunities/(:num)/scores', 'Opportunities::getScores/$1');
        $routes->get('opportunities/(:num)/stage-history', 'Opportunities::getStageHistory/$1');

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
        // Add more resources as needed
    });
});
