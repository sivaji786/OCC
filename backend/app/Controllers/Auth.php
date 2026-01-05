<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;
use Firebase\JWT\JWT;
use Exception;

class Auth extends ResourceController
{
    protected $format = 'json';

    public function login()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $model = new UserModel();
        $user  = $model->where('email', $this->request->getVar('email'))->first();

        if (!$user || !password_verify($this->request->getVar('password'), $user['password'])) {
            return $this->failUnauthorized('Invalid credentials');
        }

        $key = 'strategic_command_system_secret_key_2026_secure'; // In production, move to .env
        $iat = time();
        $exp = $iat + 3600;

        $payload = [
            'iss' => 'Strategic Command System',
            'aud' => 'Strategic Command App',
            'sub' => $user['id'],
            'iat' => $iat,
            'exp' => $exp,
            'email' => $user['email'],
            'role_id' => $user['role_id'],
        ];

        $token = JWT::encode($payload, $key, 'HS256');

        return $this->respond([
            'message' => 'Login successful',
            'token'   => $token,
            'user'    => [
                'id'         => $user['id'],
                'first_name' => $user['first_name'],
                'last_name'  => $user['last_name'],
                'email'      => $user['email'],
                'role_id'    => $user['role_id'],
            ]
        ]);
    }

    public function register()
    {
        $model = new UserModel();
        $data = [
            'role_id'    => $this->request->getVar('role_id') ?? 6, // Default to Viewer
            'first_name' => $this->request->getVar('first_name'),
            'last_name'  => $this->request->getVar('last_name'),
            'email'      => $this->request->getVar('email'),
            'password'   => $this->request->getVar('password'),
        ];

        if (!$model->insert($data)) {
            return $this->fail($model->errors());
        }

        return $this->respondCreated(['message' => 'User registered successfully']);
    }
}
