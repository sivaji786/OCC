<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class VerifyRbac extends BaseCommand
{
    protected $group       = 'Verification';
    protected $name        = 'verify:rbac';
    protected $description = 'Verifies RBAC permissions for all phases.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $rights = $db->table('rights')->orderBy('module', 'ASC')->orderBy('name', 'ASC')->get()->getResult();

        CLI::write("Current RBAC Rights in Database:", 'green');
        CLI::write(str_repeat('-', 60));
        CLI::write(sprintf("%-20s | %-40s", "Module", "Permission Name"));
        CLI::write(str_repeat('-', 60));

        $counts = [];

        foreach ($rights as $right) {
            CLI::write(sprintf("%-20s | %-40s", $right->module, $right->name));
            if (!isset($counts[$right->module])) $counts[$right->module] = 0;
            $counts[$right->module]++;
        }

        CLI::write(str_repeat('-', 60));
        CLI::write("Summary by Module:", 'yellow');
        foreach ($counts as $module => $count) {
            CLI::write("$module: $count permissions");
        }

        // Check specifically for expected modules
        $expectedModules = [
            'projects', 'tasks', 'opportunities', // Phase 1
            'budgeting', 'fms', 'revenue', 'cost', // Phase 2
            'capitalmanagement', 'poolmanagement', 'portfoliomanagement', // Phase 3
            'partners', 'agreements', 'stakeholders', 'chat', // Phase 4
            'wbs', 'timesheets', 'project_documents', 'change_requests', // Phase 5 Exec
            'operations', 'performance', 'risks', // Phase 5 Ops
            'procurement', 'inventory' // Phase 5 SC
        ];

        CLI::write(str_repeat('-', 60));
        CLI::write("Missing Modules Check:", 'yellow');
        foreach ($expectedModules as $mod) {
            if (!isset($counts[$mod])) {
                CLI::error("[MISSING] $mod");
            } else {
                CLI::write("[OK] $mod", 'green');
            }
        }
    }
}
