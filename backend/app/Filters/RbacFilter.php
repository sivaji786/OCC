<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserRoleModel;
use App\Models\RoleRightModel;
use App\Models\RightModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class RbacFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Authenticate (Reuse logic or assume AuthFilter ran first? Better to duplicate simple check or rely on context)
        // For robustness, let's extract user ID from token again.
        $key = 'strategic_command_system_secret_key_2026_secure';
        $header = $request->getServer('HTTP_AUTHORIZATION');
        
        if (!$header) return service('response')->setJSON(['message' => 'Token Required'])->setStatusCode(401);
        $token = explode(' ', $header)[1];

        try {
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            $userId = $decoded->sub;
            // Also support role_id from token if user_roles is empty? 
            // For now, let's query DB for roles.
        } catch (\Exception $e) {
            return service('response')->setJSON(['message' => 'Invalid Token'])->setStatusCode(401);
        }

        // 2. Identify Permission Needed
        $router = service('router');
        $controllerName = $router->controllerName(); // e.g., \App\Controllers\Projects
        $methodName = $router->methodName();         // e.g., index

        // Clean controller name (remove namespace)
        $controllerShort = (new \ReflectionClass($controllerName))->getShortName(); // e.g., Projects
        $permissionName = strtolower($controllerShort . '.' . $methodName);

        // 3. Check if Permission exists
        $rightModel = new RightModel();
        $right = $rightModel->where('name', $permissionName)->first();

        // If permission is not defined in DB, do we block or allow?
        // Blocking is safer (Whitelisting).
        if (!$right) {
            // Log this for debugging?
            // For now return 403 Forbidden with message
            return service('response')->setJSON(['message' => "Access Denied: Permission '$permissionName' not defined."])->setStatusCode(403);
        }

        // 4. Check if User has this Right
        $db = \Config\Database::connect();
        
        // Get User Roles (from user_roles table)
        // Also include the role_id from users table if we want dynamic hybrid
        // Let's stick to user_roles table for strictness, but we might need to seed user_roles for existing user
        
        $userRoles = $db->table('user_roles')->where('user_id', $userId)->get()->getResultArray();
        $roleIds = array_column($userRoles, 'role_id');

        // Fallback: check users table role_id if user_roles is empty (Legacy support)
        if (empty($roleIds)) {
             $user = $db->table('users')->where('id', $userId)->get()->getRow();
             if ($user && $user->role_id) {
                 $roleIds[] = $user->role_id;
             }
        }

        if (empty($roleIds)) {
             return service('response')->setJSON(['message' => 'Access Denied: No Roles Assigned'])->setStatusCode(403);
        }

        // Check if user has a Super Admin role (auto-grant all permissions)
        $superAdminRole = $db->table('roles')
            ->whereIn('id', $roleIds)
            ->where('is_super_admin', 1)
            ->countAllResults();

        if ($superAdminRole > 0) {
            return; // Super Admin has access to everything
        }

        // Check role_rights for normal roles
        $allowed = $db->table('role_rights')
            ->whereIn('role_id', $roleIds)
            ->where('right_id', $right['id'])
            ->countAllResults();

        if ($allowed > 0) {
            return; // Authorized
        }

        return service('response')->setJSON(['message' => "Access Denied: Missing permission '$permissionName'"])->setStatusCode(403);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
