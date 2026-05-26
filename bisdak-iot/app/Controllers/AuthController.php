<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LoginLogModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attemptLogin()
    {
        helper(['form']);

        // 1️⃣ Validation rules
        $rules = [
            'email' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Email or username is required',
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password is required',
                    'min_length' => 'Password must be at least 6 characters'
                ]
            ]
        ];

        // 2️⃣ Validate input
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        // 3️⃣ Find user by email or username
        $user = $userModel
            ->groupStart()
                ->where('email', $email)
                ->orWhere('username', $email)
            ->groupEnd()
            ->first();

        // 4️⃣ Check if user exists
        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email/username or password');
        }

        // 5️⃣ Check if account is active
        if ($user['is_active'] == 0) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Your account has been deactivated. Please contact the administrator.');
        }

        // 6️⃣ Verify password
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email/username or password');
        }

        // 7️⃣ Set session
        $detailTable = match ($user['role']) {
            'admin'    => 'admin_details',
            'cashier'  => 'staff_details',
            default    => 'customer_details',
        };
        $db     = \Config\Database::connect();
        $detail = $db->table($detailTable)->where('user_id', $user['id'])->get()->getRowArray();

        $firstName = $detail['first_name'] ?? '';
        $lastName  = $detail['last_name']  ?? '';

        session()->set([
            'user_id'       => $user['id'],
            'username'      => $user['username'],
            'role'          => $user['role'],
            'email'         => $user['email'],
            'first_name'    => $firstName,
            'last_name'     => $lastName,
            'full_name'     => trim($firstName . ' ' . $lastName),
            'profile_image' => $detail['profile_image'] ?? '',
            'logged_in'     => true,
        ]);

        // 🔒 Save login log
        $loginLogModel = new LoginLogModel();
        $loginLogModel->insert([
            'user_id'    => $user['id'],
            'login_time' => date('Y-m-d H:i:s'),
            'ip_address' => $this->request->getIPAddress()
        ]);

        // 8️⃣ Redirect by role
        return match ($user['role']) {
            'admin'   => redirect()->to('/admin/dashboard'),
            'cashier' => redirect()->to('/cashier/dashboard'),
            default   => redirect()->to('/customer/homepage'),
        };
    }

    public function signup()
    {
        return view('auth/signup');
    }

    public function attemptSignup()
    {
        helper(['form']);

        // Validation rules
        $rules = [
            'username' => [
                'rules'  => 'required|min_length[3]|max_length[100]|is_unique[users.username]',
                'errors' => [
                    'required'   => 'Username is required',
                    'min_length' => 'Username must be at least 3 characters',
                    'is_unique'  => 'This username is already taken'
                ]
            ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email is required',
                    'valid_email' => 'Enter a valid email',
                    'is_unique'   => 'This email is already registered'
                ]
            ],
            'password' => [
                'rules'  => 'required|min_length[6]',
                'errors' => [
                    'required'   => 'Password is required',
                    'min_length' => 'Password must be at least 6 characters'
                ]
            ],
            'confirm_password' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Please confirm your password',
                    'matches'  => 'Passwords do not match'
                ]
            ]
        ];

        // Validate input
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Insert user
        $userModel = new UserModel();
        $data = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'customer',
            'is_active' => 1,
        ];

        // Temporarily skip validation since we already ran it above
        $userModel->skipValidation(true);
        $newId = $userModel->insert($data, true);

        if ($newId) {
            // Insert customer details
            $db        = \Config\Database::connect();
            $firstName = $this->request->getPost('first_name') ?: '';
            $lastName  = $this->request->getPost('last_name') ?: '';
            $db->table('customer_details')->insert([
                'user_id'    => $newId,
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Auto-login
            $user = $userModel->find($newId);
            session()->set([
                'user_id'       => $user['id'],
                'username'      => $user['username'],
                'role'          => $user['role'],
                'email'         => $user['email'],
                'first_name'    => $firstName,
                'last_name'     => $lastName,
                'full_name'     => trim($firstName . ' ' . $lastName),
                'profile_image' => '',
                'logged_in'     => true,
            ]);

            return redirect()->to('/customer/homepage')
                ->with('signup_success', 'Welcome! Your account has been created successfully.');
        }

        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to create account. Please try again.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
