<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class Phase3Seeder extends Seeder
{
    public function run()
    {
        $this->call('CapitalManagementSeeder');
        $this->call('PoolManagementSeeder');
        $this->call('AssetControlSeeder');
        $this->call('PortfolioManagementSeeder');
        // Re-run RBAC to ensure new modules have permissions if they were missed (already handled but safe measure)
        // $this->call('RbacSeeder'); 
    }
}
