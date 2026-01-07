<?php

// Load CodeIgniter
require 'backend/app/Config/Paths.php';
$paths = new Config\Paths();
require 'backend/system/bootstrap.php';

use CodeIgniter\Config\DotEnv;
$env = new DotEnv('backend');
$env->load();

$forge = \Config\Database::forge();

$tables = [
    'project_wbs', 'project_tasks', 'task_assignments', 'timesheets', 'project_documents', 'change_requests',
    'sops', 'process_workflows', 'capacity_plans', 'performance_kpis', 'operational_risks',
    'vendor_licenses', 'purchase_orders', 'inventory_items', 'inventory_transactions', 'procurement_contracts'
];

foreach ($tables as $table) {
    if ($forge->dropTable($table, true)) {
        echo "Dropped table: $table\n";
    }
}

echo "Tables dropped. You can now run php spark migrate.\n";
