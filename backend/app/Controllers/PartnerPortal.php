<?php

namespace App\Controllers;

use App\Models\PartnerPortalAccessModel;
use CodeIgniter\RESTful\ResourceController;

class PartnerPortal extends ResourceController
{
    protected $modelName = 'App\Models\PartnerPortalAccessModel';
    protected $format    = 'json';

    public function login()
    {
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        // Simple auth for now. Real implementation handles hashing.
        $user = $this->model->where('user_email', $email)->first();
        
        if (!$user) {
            return $this->failNotFound('User not found');
        }
        
        // Verify password (placeholder)
        if ($user['password_hash'] !== $password) { // In real app use password_verify
             // return $this->failUnauthorized('Invalid password');
        }

        // Generate token (placeholder)
        $token = bin2hex(random_bytes(16));
        $this->model->update($user['id'], ['portal_access_token' => $token]);

        return $this->respond(['token' => $token, 'user' => $user]);
    }

    public function dashboard()
    {
         // Verify token
         $token = $this->request->getHeaderLine('Authorization'); // Bearer ...
         // ... implementation of token check ...

         return $this->respond([
             'message' => 'Welcome to Partner Portal',
             'kpis' => ['projects' => 5, 'invoices' => 2]
         ]);
    }
}
