<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    private function getDetailTable(string $role): string
    {
        return match ($role) {
            'admin'    => 'admin_details',
            'cashier'  => 'staff_details',
            'customer' => 'customer_details',
            default    => 'customer_details',
        };
    }

    private function getUserDetail(int $userId, string $role): ?array
    {
        $db    = \Config\Database::connect();
        $table = $this->getDetailTable($role);
        return $db->table($table)->where('user_id', $userId)->get()->getRowArray();
    }

    private function tableHasField(string $table, string $field): bool
    {
        return \Config\Database::connect()->fieldExists($field, $table);
    }

    private function extractRole(mixed $user): string
    {
        return is_array($user) ? (string) ($user['role'] ?? '') : '';
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId  = session()->get('user_id');
        $user    = $this->userModel->find($userId) ?? [];
        $role    = $this->extractRole($user);
        $detail  = $this->getUserDetail($userId, $role) ?? [];
        unset($detail['id']);

        // Merge: detail values win for shared fields, but keep users.email
        $merged = array_merge($detail, $user);

        return view('auth/profile', [
            'activeMenu' => 'profile',
            'user'       => $merged,
        ]);
    }

    public function updatePhoto()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Unauthorized access',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $userId = session()->get('user_id');
        $file   = $this->request->getFile('profilePhoto');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                return $this->response->setJSON([
                    'success'    => false,
                    'message'    => 'Invalid file type. Only JPG, PNG, and GIF are allowed.',
                    'csrf_token' => csrf_hash(),
                ]);
            }

            // Validate file size (max 2MB)
            if ($file->getSize() > 2048000) {
                return $this->response->setJSON([
                    'success'    => false,
                    'message'    => 'File size exceeds 2MB limit.',
                    'csrf_token' => csrf_hash(),
                ]);
            }

            $newName    = $file->getRandomName();
            $uploadPath = FCPATH . 'uploads/profile/';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if ($file->move($uploadPath, $newName)) {
                // Update profile_image in the detail table
                $user  = $this->userModel->find($userId);
                $role  = $this->extractRole($user);
                $db    = \Config\Database::connect();
                $table = $this->getDetailTable($role);
                $db->table($table)->where('user_id', $userId)->update(['profile_image' => $newName]);

                session()->set('profile_image', $newName);

                return $this->response->setJSON([
                    'success'    => true,
                    'message'    => 'Profile photo updated successfully',
                    'filename'   => $newName,
                    'csrf_token' => csrf_hash(),
                ]);
            }
        }

        return $this->response->setJSON([
            'success'    => false,
            'message'    => 'Failed to upload profile photo',
            'csrf_token' => csrf_hash(),
        ]);
    }

    public function updateInfo()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Unauthorized access',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $userId = session()->get('user_id');
        $user   = $this->userModel->find($userId);

        $firstName = trim((string) $this->request->getPost('firstName'));
        $lastName  = trim((string) $this->request->getPost('lastName'));
        $email     = trim((string) $this->request->getPost('email'));
        $phone     = trim((string) $this->request->getPost('phone'));
        $address   = trim((string) $this->request->getPost('address'));

        if ($firstName === '' || $lastName === '' || $email === '') {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'First name, last name, and email are required.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Please enter a valid email address.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if ($phone !== '' && strlen($phone) > 20) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Contact number must be 20 characters or less.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if ($address !== '' && strlen($address) > 500) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Address must be 500 characters or less.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        // Check email uniqueness (excluding current user)
        $existingUser = $this->userModel->where('email', $email)
                                        ->where('id !=', $userId)
                                        ->first();

        if ($existingUser) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Email already exists.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        // Update email on users table
        $this->userModel->skipValidation(true)->update($userId, ['email' => $email]);
        session()->set('email', $email);

        // Update name/phone on detail table
        $db    = \Config\Database::connect();
        $table = $this->getDetailTable($this->extractRole($user));
        $detailData = [
            'first_name' => $firstName,
            'last_name'  => $lastName,
        ];

        if ($this->tableHasField($table, 'phone')) {
            $detailData['phone'] = $phone !== '' ? $phone : null;
        }

        if ($this->tableHasField($table, 'address')) {
            $detailData['address'] = $address !== '' ? $address : null;
        }

        if ($this->tableHasField($table, 'updated_at')) {
            $detailData['updated_at'] = date('Y-m-d H:i:s');
        }

        $db->table($table)->where('user_id', $userId)->update($detailData);

        session()->set('full_name', $firstName . ' ' . $lastName);
        session()->set('first_name', $firstName);
        session()->set('last_name', $lastName);

        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Profile updated successfully',
            'csrf_token' => csrf_hash(),
        ]);
    }

    public function changePassword()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Unauthorized access',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $userId          = session()->get('user_id');
        $currentPassword = (string) $this->request->getPost('currentPassword');
        $newPassword     = (string) $this->request->getPost('newPassword');
        $confirmPassword = (string) $this->request->getPost('confirmPassword');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'All password fields are required.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $user = $this->userModel->find($userId);

        if (!$user || empty($user['password'])) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'User not found',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if (!password_verify($currentPassword, (string)$user['password'])) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Current password is incorrect.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if (password_verify($newPassword, (string) $user['password'])) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'New password must be different from the current password.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if ($newPassword !== $confirmPassword) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Passwords do not match.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if (strlen($newPassword) < 6) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Password must be at least 6 characters long',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $this->userModel->skipValidation(true)->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);

        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Password changed successfully',
            'csrf_token' => csrf_hash(),
        ]);
    }
}
