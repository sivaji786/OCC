<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectDetailSeeder extends Seeder
{
    public function run()
    {
        // Get first two projects
        $db = \Config\Database::connect();
        $projects = $db->table('projects')->select('id')->limit(2)->get()->getResultArray();
        
        if (count($projects) < 1) {
            echo "No projects found. Please seed projects first.\n";
            return;
        }
        
        $projectId1 = $projects[0]['id'];
        $projectId2 = isset($projects[1]) ? $projects[1]['id'] : $projectId1;

        // ============ PROJECT 1 DATA ============
        
        // Milestones for Project 1
        $milestones = [
            [
                'project_id' => $projectId1,
                'name' => 'Requirements Gathering',
                'description' => 'Collect and document all project requirements from stakeholders',
                'due_date' => '2024-02-15',
                'status' => 'Completed',
                'completion_percentage' => 100,
            ],
            [
                'project_id' => $projectId1,
                'name' => 'Design Phase',
                'description' => 'Create system architecture, database design, and UI/UX mockups',
                'due_date' => '2024-03-30',
                'status' => 'In Progress',
                'completion_percentage' => 75,
            ],
            [
                'project_id' => $projectId1,
                'name' => 'Development Sprint 1',
                'description' => 'Build core functionality and backend APIs',
                'due_date' => '2024-05-15',
                'status' => 'In Progress',
                'completion_percentage' => 45,
            ],
            [
                'project_id' => $projectId1,
                'name' => 'Development Sprint 2',
                'description' => 'Frontend development and integration',
                'due_date' => '2024-06-30',
                'status' => 'Not Started',
                'completion_percentage' => 0,
            ],
            [
                'project_id' => $projectId1,
                'name' => 'Testing & QA',
                'description' => 'Comprehensive testing including unit, integration, and UAT',
                'due_date' => '2024-08-15',
                'status' => 'Not Started',
                'completion_percentage' => 0,
            ],
            [
                'project_id' => $projectId1,
                'name' => 'Deployment',
                'description' => 'Production deployment and go-live',
                'due_date' => '2024-09-30',
                'status' => 'Not Started',
                'completion_percentage' => 0,
            ],
        ];

        $milestoneModel = new \App\Models\ProjectMilestoneModel();
        foreach ($milestones as $milestone) {
            $milestoneModel->insert($milestone);
        }

        // Risks for Project 1
        $risks = [
            [
                'project_id' => $projectId1,
                'title' => 'Budget Overrun Risk',
                'description' => 'Current spending trajectory indicates potential budget overrun by Q3. Resource costs higher than estimated.',
                'risk_type' => 'Risk',
                'severity' => 'High',
                'status' => 'Open',
                'mitigation_plan' => 'Weekly budget reviews, cost optimization measures, and vendor negotiations in progress',
                'owner' => 'Project Manager',
                'identified_date' => '2024-01-15',
            ],
            [
                'project_id' => $projectId1,
                'title' => 'Resource Availability',
                'description' => 'Key technical resources may not be available in Q2 due to competing priorities',
                'risk_type' => 'Risk',
                'severity' => 'Medium',
                'status' => 'Mitigated',
                'mitigation_plan' => 'Cross-training team members, hiring contractors, and adjusting timeline',
                'owner' => 'HR Manager',
                'identified_date' => '2024-01-20',
            ],
            [
                'project_id' => $projectId1,
                'title' => 'Third-Party API Integration Delay',
                'description' => 'Vendor API documentation incomplete and integration is delayed by 3 weeks',
                'risk_type' => 'Issue',
                'severity' => 'Critical',
                'status' => 'Open',
                'mitigation_plan' => 'Working directly with vendor technical team, developing workaround solution',
                'owner' => 'Tech Lead',
                'identified_date' => '2024-02-01',
            ],
            [
                'project_id' => $projectId1,
                'title' => 'Scope Creep',
                'description' => 'Stakeholders requesting additional features not in original scope',
                'risk_type' => 'Risk',
                'severity' => 'Medium',
                'status' => 'Open',
                'mitigation_plan' => 'Formal change request process implemented, prioritization matrix created',
                'owner' => 'Product Owner',
                'identified_date' => '2024-02-10',
            ],
            [
                'project_id' => $projectId1,
                'title' => 'Security Compliance Gap',
                'description' => 'Initial security audit identified gaps in data encryption standards',
                'risk_type' => 'Issue',
                'severity' => 'High',
                'status' => 'Mitigated',
                'mitigation_plan' => 'Security patches applied, additional encryption layer implemented',
                'owner' => 'Security Lead',
                'identified_date' => '2024-01-25',
            ],
        ];

        $riskModel = new \App\Models\ProjectRiskModel();
        foreach ($risks as $risk) {
            $riskModel->insert($risk);
        }

        // Suppliers for Project 1
        $suppliers = [
            [
                'project_id' => $projectId1,
                'supplier_name' => 'TechVendor Inc',
                'contact_person' => 'John Smith',
                'email' => 'john.smith@techvendor.com',
                'phone' => '+1-555-0123',
                'service_category' => 'IT Services',
                'contract_value' => 250000.00,
                'contract_start_date' => '2024-01-01',
                'contract_end_date' => '2024-12-31',
                'status' => 'Active',
            ],
            [
                'project_id' => $projectId1,
                'supplier_name' => 'CloudHost Pro',
                'contact_person' => 'Sarah Johnson',
                'email' => 'sarah.j@cloudhost.com',
                'phone' => '+1-555-0456',
                'service_category' => 'Infrastructure',
                'contract_value' => 120000.00,
                'contract_start_date' => '2024-01-15',
                'contract_end_date' => '2025-01-14',
                'status' => 'Active',
            ],
            [
                'project_id' => $projectId1,
                'supplier_name' => 'DataSecure Solutions',
                'contact_person' => 'Michael Chen',
                'email' => 'm.chen@datasecure.com',
                'phone' => '+1-555-0789',
                'service_category' => 'Security',
                'contract_value' => 85000.00,
                'contract_start_date' => '2024-02-01',
                'contract_end_date' => '2024-11-30',
                'status' => 'Active',
            ],
            [
                'project_id' => $projectId1,
                'supplier_name' => 'UX Design Studio',
                'contact_person' => 'Emily Rodriguez',
                'email' => 'emily@uxstudio.com',
                'phone' => '+1-555-0321',
                'service_category' => 'Design',
                'contract_value' => 45000.00,
                'contract_start_date' => '2024-01-10',
                'contract_end_date' => '2024-06-30',
                'status' => 'Completed',
            ],
        ];

        $supplierModel = new \App\Models\ProjectSupplierModel();
        foreach ($suppliers as $supplier) {
            $supplierModel->insert($supplier);
        }

        // Resource Assignments for Project 1 (using existing resources)
        $assignments = [
            [
                'project_id' => $projectId1,
                'resource_id' => 1,
                'role_in_project' => 'Lead Developer',
                'allocation_percentage' => 100,
                'start_date' => '2024-01-01',
                'end_date' => '2024-12-31',
            ],
            [
                'project_id' => $projectId1,
                'resource_id' => 2,
                'role_in_project' => 'Project Manager',
                'allocation_percentage' => 100,
                'start_date' => '2024-01-01',
                'end_date' => '2024-12-31',
            ],
        ];

        // Check if more resources exist
        $resourceCount = $db->table('resources')->countAllResults();
        if ($resourceCount >= 3) {
            $assignments[] = [
                'project_id' => $projectId1,
                'resource_id' => 3,
                'role_in_project' => 'Frontend Developer',
                'allocation_percentage' => 80,
                'start_date' => '2024-02-01',
                'end_date' => '2024-09-30',
            ];
        }
        if ($resourceCount >= 4) {
            $assignments[] = [
                'project_id' => $projectId1,
                'resource_id' => 4,
                'role_in_project' => 'QA Engineer',
                'allocation_percentage' => 50,
                'start_date' => '2024-06-01',
                'end_date' => '2024-12-31',
            ];
        }

        $db->table('project_resource_assignments')->insertBatch($assignments);

        // ============ PROJECT 2 DATA (if exists) ============
        if ($projectId2 !== $projectId1) {
            // Milestones for Project 2
            $milestones2 = [
                [
                    'project_id' => $projectId2,
                    'name' => 'Infrastructure Setup',
                    'description' => 'Set up cloud infrastructure and development environments',
                    'due_date' => '2024-03-01',
                    'status' => 'Completed',
                    'completion_percentage' => 100,
                ],
                [
                    'project_id' => $projectId2,
                    'name' => 'Data Migration Planning',
                    'description' => 'Plan and design data migration strategy',
                    'due_date' => '2024-04-15',
                    'status' => 'In Progress',
                    'completion_percentage' => 60,
                ],
                [
                    'project_id' => $projectId2,
                    'name' => 'Pilot Migration',
                    'description' => 'Execute pilot migration with test data',
                    'due_date' => '2024-06-01',
                    'status' => 'Not Started',
                    'completion_percentage' => 0,
                ],
            ];

            foreach ($milestones2 as $milestone) {
                $milestoneModel->insert($milestone);
            }

            // Risks for Project 2
            $risks2 = [
                [
                    'project_id' => $projectId2,
                    'title' => 'Data Loss Risk',
                    'description' => 'Potential data loss during migration process',
                    'risk_type' => 'Risk',
                    'severity' => 'Critical',
                    'status' => 'Open',
                    'mitigation_plan' => 'Multiple backup strategies, rollback procedures in place',
                    'owner' => 'Data Architect',
                    'identified_date' => '2024-02-15',
                ],
                [
                    'project_id' => $projectId2,
                    'title' => 'Performance Degradation',
                    'description' => 'System performance may degrade during migration',
                    'risk_type' => 'Risk',
                    'severity' => 'Medium',
                    'status' => 'Mitigated',
                    'mitigation_plan' => 'Off-peak migration schedule, performance monitoring',
                    'owner' => 'Infrastructure Lead',
                    'identified_date' => '2024-02-20',
                ],
            ];

            foreach ($risks2 as $risk) {
                $riskModel->insert($risk);
            }

            // Suppliers for Project 2
            $suppliers2 = [
                [
                    'project_id' => $projectId2,
                    'supplier_name' => 'AWS Cloud Services',
                    'contact_person' => 'David Kim',
                    'email' => 'david.kim@aws.com',
                    'phone' => '+1-555-1111',
                    'service_category' => 'Cloud Infrastructure',
                    'contract_value' => 180000.00,
                    'contract_start_date' => '2024-02-01',
                    'contract_end_date' => '2025-01-31',
                    'status' => 'Active',
                ],
            ];

            foreach ($suppliers2 as $supplier) {
                $supplierModel->insert($supplier);
            }

            // Resource Assignments for Project 2
            $assignments2 = [
                [
                    'project_id' => $projectId2,
                    'resource_id' => 1,
                    'role_in_project' => 'Technical Lead',
                    'allocation_percentage' => 50,
                    'start_date' => '2024-02-01',
                    'end_date' => '2024-12-31',
                ],
            ];

            if ($resourceCount >= 2) {
                $assignments2[] = [
                    'project_id' => $projectId2,
                    'resource_id' => 2,
                    'role_in_project' => 'Migration Specialist',
                    'allocation_percentage' => 100,
                    'start_date' => '2024-02-01',
                    'end_date' => '2024-08-31',
                ];
            }

            $db->table('project_resource_assignments')->insertBatch($assignments2);
        }

        echo "Project detail data seeded successfully!\n";
    }
}
