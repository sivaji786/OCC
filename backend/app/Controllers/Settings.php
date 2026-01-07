<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\CompanyTypeModel;

class Settings extends ResourceController
{
    protected $format = 'json';

    /**
     * Get all company types
     */
    public function getCompanyTypes()
    {
        $model = new CompanyTypeModel();
        $types = $model->findAll();
        return $this->respond($types);
    }

    /**
     * Get current company type setting (from user or system config)
     * For now, we'll store it in a simple settings table or return from user context
     */
    public function getCurrentCompanyType()
    {
        // This could be stored per-user or globally
        // For simplicity, let's return from user's company_type_id
        $db = \Config\Database::connect();
        
        // Get user ID from JWT (similar to RbacFilter)
        $key = 'strategic_command_system_secret_key_2026_secure';
        $header = $this->request->getServer('HTTP_AUTHORIZATION');
        
        if (!$header) {
            return $this->failUnauthorized('Token Required');
        }
        
        $token = explode(' ', $header)[1];
        
        try {
            $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($key, 'HS256'));
            $userId = $decoded->sub;
        } catch (\Exception $e) {
            return $this->failUnauthorized('Invalid Token');
        }

        $user = $db->table('users')->where('id', $userId)->get()->getRow();
        
        if (!$user || !$user->company_type_id) {
            return $this->respond(['company_type_id' => null]);
        }

        $companyType = $db->table('company_types')->where('id', $user->company_type_id)->get()->getRow();
        
        return $this->respond([
            'company_type_id' => $user->company_type_id,
            'company_type' => $companyType
        ]);
    }

    /**
     * Set company type for current user
     */
    public function setCompanyType()
    {
        $data = $this->request->getJSON(true);
        $companyTypeId = $data['company_type_id'] ?? null;

        if (!$companyTypeId) {
            return $this->fail('company_type_id is required');
        }

        // Get user ID from JWT
        $key = 'strategic_command_system_secret_key_2026_secure';
        $header = $this->request->getServer('HTTP_AUTHORIZATION');
        
        if (!$header) {
            return $this->failUnauthorized('Token Required');
        }
        
        $token = explode(' ', $header)[1];
        
        try {
            $decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key($key, 'HS256'));
            $userId = $decoded->sub;
        } catch (\Exception $e) {
            return $this->failUnauthorized('Invalid Token');
        }

        // Update user's company_type_id
        $db = \Config\Database::connect();
        $db->table('users')->where('id', $userId)->update(['company_type_id' => $companyTypeId]);

        return $this->respond(['message' => 'Company type updated successfully']);
    }

    /**
     * Get roles filtered by company type
     */
    public function getRolesByCompanyType($companyTypeId = null)
    {
        $db = \Config\Database::connect();
        
        if (!$companyTypeId) {
            return $this->fail('company_type_id is required');
        }

        $roles = $db->table('roles')
            ->where('company_type_id', $companyTypeId)
            ->orWhere('company_type_id', null) // Include global roles
            ->get()
            ->getResultArray();

        return $this->respond($roles);
    }

    // ==================== USER MANAGEMENT ====================

    /**
     * Get all users with their roles
     */
    public function getUsers()
    {
        $db = \Config\Database::connect();
        
        $users = $db->table('users')
            ->select('users.*, GROUP_CONCAT(roles.name) as role_names')
            ->join('user_roles', 'user_roles.user_id = users.id', 'left')
            ->join('roles', 'roles.id = user_roles.role_id', 'left')
            ->groupBy('users.id')
            ->get()
            ->getResultArray();

        return $this->respond($users);
    }

    /**
     * Create a new user
     */
    public function createUser()
    {
        $data = $this->request->getJSON(true);
        
        $db = \Config\Database::connect();
        
        // Hash password
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        // Set default status if not provided
        if (!isset($data['status'])) {
            $data['status'] = 'active';
        }
        
        $db->table('users')->insert($data);
        $userId = $db->insertID();
        
        return $this->respondCreated(['id' => $userId, 'message' => 'User created successfully']);
    }

    /**
     * Update user
     */
    public function updateUser($id)
    {
        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        // Hash password if provided
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        $db->table('users')->where('id', $id)->update($data);
        
        return $this->respond(['message' => 'User updated successfully']);
    }

    /**
     * Delete user
     */
    public function deleteUser($id)
    {
        $db = \Config\Database::connect();
        
        // Delete user roles first
        $db->table('user_roles')->where('user_id', $id)->delete();
        
        // Delete user
        $db->table('users')->where('id', $id)->delete();
        
        return $this->respond(['message' => 'User deleted successfully']);
    }

    /**
     * Get user's roles
     */
    public function getUserRoles($userId)
    {
        $db = \Config\Database::connect();
        
        $roles = $db->table('user_roles')
            ->select('roles.*')
            ->join('roles', 'roles.id = user_roles.role_id')
            ->where('user_roles.user_id', $userId)
            ->get()
            ->getResultArray();
        
        return $this->respond($roles);
    }

    /**
     * Assign role to user
     */
    public function assignRoleToUser($userId)
    {
        $data = $this->request->getJSON(true);
        $roleId = $data['role_id'] ?? null;
        
        if (!$roleId) {
            return $this->fail('role_id is required');
        }
        
        $db = \Config\Database::connect();
        
        // Check if already assigned
        $exists = $db->table('user_roles')
            ->where(['user_id' => $userId, 'role_id' => $roleId])
            ->countAllResults();
        
        if ($exists) {
            return $this->fail('Role already assigned to user');
        }
        
        $db->table('user_roles')->insert(['user_id' => $userId, 'role_id' => $roleId]);
        
        return $this->respond(['message' => 'Role assigned successfully']);
    }

    /**
     * Remove role from user
     */
    public function removeRoleFromUser($userId, $roleId)
    {
        $db = \Config\Database::connect();
        $db->table('user_roles')->where(['user_id' => $userId, 'role_id' => $roleId])->delete();
        
        return $this->respond(['message' => 'Role removed successfully']);
    }

    // ==================== ROLE MANAGEMENT ====================

    /**
     * Get all roles
     */
    public function getRoles()
    {
        $db = \Config\Database::connect();
        
        $roles = $db->table('roles')
            ->select('roles.*, company_types.name as company_type_name, COUNT(DISTINCT user_roles.user_id) as user_count, COUNT(DISTINCT role_rights.right_id) as rights_count')
            ->join('company_types', 'company_types.id = roles.company_type_id', 'left')
            ->join('user_roles', 'user_roles.role_id = roles.id', 'left')
            ->join('role_rights', 'role_rights.role_id = roles.id', 'left')
            ->groupBy('roles.id')
            ->get()
            ->getResultArray();
        
        return $this->respond($roles);
    }

    /**
     * Create role
     */
    public function createRole()
    {
        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        $db->table('roles')->insert($data);
        $roleId = $db->insertID();
        
        return $this->respondCreated(['id' => $roleId, 'message' => 'Role created successfully']);
    }

    /**
     * Update role
     */
    public function updateRole($id)
    {
        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        $db->table('roles')->where('id', $id)->update($data);
        
        return $this->respond(['message' => 'Role updated successfully']);
    }

    /**
     * Delete role
     */
    public function deleteRole($id)
    {
        $db = \Config\Database::connect();
        
        // Check if role is assigned to users
        $userCount = $db->table('user_roles')->where('role_id', $id)->countAllResults();
        if ($userCount > 0) {
            return $this->fail('Cannot delete role that is assigned to users');
        }
        
        // Delete role rights first
        $db->table('role_rights')->where('role_id', $id)->delete();
        
        // Delete role
        $db->table('roles')->where('id', $id)->delete();
        
        return $this->respond(['message' => 'Role deleted successfully']);
    }

    /**
     * Get role's rights
     */
    public function getRoleRights($roleId)
    {
        $db = \Config\Database::connect();
        
        $rights = $db->table('role_rights')
            ->select('rights.*')
            ->join('rights', 'rights.id = role_rights.right_id')
            ->where('role_rights.role_id', $roleId)
            ->get()
            ->getResultArray();
        
        return $this->respond($rights);
    }

    /**
     * Assign right to role
     */
    public function assignRightToRole($roleId)
    {
        $data = $this->request->getJSON(true);
        $rightId = $data['right_id'] ?? null;
        
        if (!$rightId) {
            return $this->fail('right_id is required');
        }
        
        $db = \Config\Database::connect();
        
        // Check if already assigned
        $exists = $db->table('role_rights')
            ->where(['role_id' => $roleId, 'right_id' => $rightId])
            ->countAllResults();
        
        if ($exists) {
            return $this->fail('Right already assigned to role');
        }
        
        $db->table('role_rights')->insert(['role_id' => $roleId, 'right_id' => $rightId]);
        
        return $this->respond(['message' => 'Right assigned successfully']);
    }

    /**
     * Remove right from role
     */
    public function removeRightFromRole($roleId, $rightId)
    {
        $db = \Config\Database::connect();
        $db->table('role_rights')->where(['role_id' => $roleId, 'right_id' => $rightId])->delete();
        
        return $this->respond(['message' => 'Right removed successfully']);
    }

    // ==================== RIGHTS MANAGEMENT ====================

    /**
     * Get all rights
     */
    public function getRights()
    {
        $db = \Config\Database::connect();
        
        $rights = $db->table('rights')
            ->select('rights.*, COUNT(role_rights.role_id) as role_count')
            ->join('role_rights', 'role_rights.right_id = rights.id', 'left')
            ->groupBy('rights.id')
            ->orderBy('rights.name', 'ASC')
            ->get()
            ->getResultArray();
        
        return $this->respond($rights);
    }

    /**
     * Create right
     */
    public function createRight()
    {
        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        $db->table('rights')->insert($data);
        $rightId = $db->insertID();
        
        return $this->respondCreated(['id' => $rightId, 'message' => 'Right created successfully']);
    }

    /**
     * Update right
     */
    public function updateRight($id)
    {
        $data = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        $db->table('rights')->where('id', $id)->update($data);
        
        return $this->respond(['message' => 'Right updated successfully']);
    }

    /**
     * Delete right
     */
    public function deleteRight($id)
    {
        $db = \Config\Database::connect();
        
        // Check if right is assigned to roles
        $roleCount = $db->table('role_rights')->where('right_id', $id)->countAllResults();
        if ($roleCount > 0) {
            return $this->fail('Cannot delete right that is assigned to roles');
        }
        
        // Delete right
        $db->table('rights')->where('id', $id)->delete();
        
        return $this->respond(['message' => 'Right deleted successfully']);
    }
}
