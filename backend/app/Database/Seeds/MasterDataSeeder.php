<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run()
    {
        // Business Units
        $businessUnits = [
            ['code' => 'OPS', 'name' => 'Operations', 'description' => 'Operations and delivery', 'status' => 'Active'],
            ['code' => 'TECH', 'name' => 'Technology', 'description' => 'Technology and engineering', 'status' => 'Active'],
            ['code' => 'FIN', 'name' => 'Finance', 'description' => 'Finance and accounting', 'status' => 'Active'],
            ['code' => 'MKT', 'name' => 'Marketing', 'description' => 'Marketing and communications', 'status' => 'Active'],
        ];
        $this->db->table('business_units')->insertBatch($businessUnits);

        // Project Types
        $projectTypes = [
            ['code' => 'STRAT', 'name' => 'Strategic Initiative', 'description' => 'Strategic business initiatives', 'status' => 'Active'],
            ['code' => 'INFRA', 'name' => 'Infrastructure', 'description' => 'Infrastructure projects', 'status' => 'Active'],
            ['code' => 'PROD', 'name' => 'Product Development', 'description' => 'New product development', 'status' => 'Active'],
            ['code' => 'PROC', 'name' => 'Process Improvement', 'description' => 'Process optimization', 'status' => 'Active'],
        ];
        $this->db->table('project_types')->insertBatch($projectTypes);

        // Skills
        $skills = [
            ['name' => 'JavaScript', 'category' => 'Technical', 'description' => 'JavaScript programming', 'status' => 'Active'],
            ['name' => 'Python', 'category' => 'Technical', 'description' => 'Python programming', 'status' => 'Active'],
            ['name' => 'Project Management', 'category' => 'Management', 'description' => 'Project management skills', 'status' => 'Active'],
            ['name' => 'Data Analysis', 'category' => 'Technical', 'description' => 'Data analysis and visualization', 'status' => 'Active'],
            ['name' => 'Leadership', 'category' => 'Soft Skills', 'description' => 'Team leadership', 'status' => 'Active'],
        ];
        $this->db->table('skills')->insertBatch($skills);

        // Departments
        $departments = [
            ['code' => 'ENG', 'name' => 'Engineering', 'manager_name' => 'John Doe', 'description' => 'Engineering department', 'status' => 'Active'],
            ['code' => 'HR', 'name' => 'Human Resources', 'manager_name' => 'Jane Smith', 'description' => 'HR department', 'status' => 'Active'],
            ['code' => 'SALES', 'name' => 'Sales', 'manager_name' => 'Bob Johnson', 'description' => 'Sales department', 'status' => 'Active'],
            ['code' => 'FIN', 'name' => 'Finance', 'manager_name' => 'Alice Brown', 'description' => 'Finance department', 'status' => 'Active'],
        ];
        $this->db->table('departments')->insertBatch($departments);

        // Locations
        $locations = [
            ['name' => 'New York HQ', 'city' => 'New York', 'country' => 'USA', 'address' => '123 Main St', 'status' => 'Active'],
            ['name' => 'London Office', 'city' => 'London', 'country' => 'UK', 'address' => '456 High St', 'status' => 'Active'],
            ['name' => 'Singapore Hub', 'city' => 'Singapore', 'country' => 'Singapore', 'address' => '789 Marina Blvd', 'status' => 'Active'],
            ['name' => 'Tokyo Branch', 'city' => 'Tokyo', 'country' => 'Japan', 'address' => '321 Shibuya', 'status' => 'Active'],
        ];
        $this->db->table('locations')->insertBatch($locations);
    }
}
