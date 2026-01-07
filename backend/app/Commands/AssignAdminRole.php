<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class AssignAdminRole extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'db:assign-admin';
    protected $description = 'Assigns System Admin role to the first user';

    public function run(array $params)
    {
        $db = \Config\Database::connect();

        // Get first user
        $user = $db->table('users')->orderBy('id', 'ASC')->get()->getRow();
        
        if (!$user) {
            CLI::error('No users found in database');
            return;
        }

        $username = $user->email ?? "User ID {$user->id}";
        CLI::write("Found user: {$username} (ID: {$user->id})", 'green');

        // Get System Admin role
        $systemAdminRole = $db->table('roles')->where('name', 'System Admin')->get()->getRow();
        
        if (!$systemAdminRole) {
            CLI::error('System Admin role not found');
            return;
        }

        CLI::write("Found System Admin role (ID: {$systemAdminRole->id})", 'green');

        // Check if already assigned
        $existing = $db->table('user_roles')
            ->where(['user_id' => $user->id, 'role_id' => $systemAdminRole->id])
            ->countAllResults();

        if ($existing) {
            CLI::write("User {$username} already has System Admin role", 'yellow');
            return;
        }

        // Assign role
        $db->table('user_roles')->insert([
            'user_id' => $user->id,
            'role_id' => $systemAdminRole->id
        ]);

        CLI::write("Successfully assigned System Admin role to {$username}!", 'green');
        CLI::write("User can now access all Settings endpoints", 'green');
    }
}
