<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run()
    {
        $resourceModel = new \App\Models\ResourceModel();
        $skillModel = new \App\Models\ResourceSkillModel();
        
        $resources = [
            [
                'employee_id' => 'EMP001',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'email' => 'john.smith@occ.com',
                'phone' => '+1-555-0101',
                'resource_type' => 'Employee',
                'role' => 'Senior Developer',
                'department' => 'Technology',
                'location' => 'New York',
                'availability_status' => 'Available',
                'hourly_rate' => 85.00,
                'hire_date' => '2022-03-15',
            ],
            [
                'employee_id' => 'EMP002',
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarah.johnson@occ.com',
                'phone' => '+1-555-0102',
                'resource_type' => 'Employee',
                'role' => 'Project Manager',
                'department' => 'Operations',
                'location' => 'London',
                'availability_status' => 'Allocated',
                'hourly_rate' => 95.00,
                'hire_date' => '2021-01-10',
            ],
            [
                'employee_id' => 'CON001',
                'first_name' => 'Michael',
                'last_name' => 'Chen',
                'email' => 'michael.chen@contractor.com',
                'phone' => '+1-555-0103',
                'resource_type' => 'Contractor',
                'role' => 'UI/UX Designer',
                'department' => 'Design',
                'location' => 'Remote',
                'availability_status' => 'Available',
                'hourly_rate' => 75.00,
                'hire_date' => '2023-06-01',
                'contract_end_date' => '2024-06-01',
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'Emily',
                'last_name' => 'Rodriguez',
                'email' => 'emily.rodriguez@occ.com',
                'phone' => '+1-555-0104',
                'resource_type' => 'Employee',
                'role' => 'Data Analyst',
                'department' => 'Analytics',
                'location' => 'Dubai',
                'availability_status' => 'Available',
                'hourly_rate' => 70.00,
                'hire_date' => '2023-02-20',
            ],
        ];

        foreach ($resources as $resource) {
            $resourceModel->insert($resource);
        }

        // Add skills
        $skills = [
            ['resource_id' => 1, 'skill_name' => 'React', 'proficiency_level' => 'Expert', 'years_of_experience' => 5.0],
            ['resource_id' => 1, 'skill_name' => 'Node.js', 'proficiency_level' => 'Advanced', 'years_of_experience' => 4.0],
            ['resource_id' => 2, 'skill_name' => 'Agile/Scrum', 'proficiency_level' => 'Expert', 'years_of_experience' => 6.0],
            ['resource_id' => 2, 'skill_name' => 'Risk Management', 'proficiency_level' => 'Advanced', 'years_of_experience' => 5.0],
            ['resource_id' => 3, 'skill_name' => 'Figma', 'proficiency_level' => 'Expert', 'years_of_experience' => 4.0],
            ['resource_id' => 3, 'skill_name' => 'Adobe XD', 'proficiency_level' => 'Advanced', 'years_of_experience' => 3.0],
            ['resource_id' => 4, 'skill_name' => 'SQL', 'proficiency_level' => 'Advanced', 'years_of_experience' => 3.0],
            ['resource_id' => 4, 'skill_name' => 'Python', 'proficiency_level' => 'Intermediate', 'years_of_experience' => 2.0],
        ];

        foreach ($skills as $skill) {
            $skillModel->insert($skill);
        }
    }
}
