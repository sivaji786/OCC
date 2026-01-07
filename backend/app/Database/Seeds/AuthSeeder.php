<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AuthSeeder extends Seeder
{
    public function run()
    {
        // 1. Roles
        $roles = [
            ['name' => 'Admin', 'description' => 'System Administrator'],
            ['name' => 'PMO', 'description' => 'Project Management Office'],
            ['name' => 'Project Manager', 'description' => 'Project Manager'],
            ['name' => 'Investment Manager', 'description' => 'Investment Manager'],
            ['name' => 'Analyst', 'description' => 'Business Analyst'],
            ['name' => 'Viewer', 'description' => 'Read-only access'],
        ];

        // Ensure roles don't duplicate
        foreach ($roles as $role) {
            if ($this->db->table('roles')->where('name', $role['name'])->countAllResults() == 0) {
                $this->db->table('roles')->insert($role);
            }
        }

        // 2. Admin User
        $adminRole = $this->db->table('roles')->where('name', 'Admin')->get()->getRow();
        
        if ($this->db->table('users')->where('email', 'admin@example.com')->countAllResults() == 0) {
            $this->db->table('users')->insert([
                'role_id'    => $adminRole->id,
                'first_name' => 'System',
                'last_name'  => 'Admin',
                'email'      => 'admin@example.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s'),
                // 'status'     => 'Active' // Users table doesn't have status column
            ]);
        }
    }
}
