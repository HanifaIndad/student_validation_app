<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AccountController extends BaseController
{
    public function account(): string
    {
        $userId = session()->get('user_id');
        $user   = model(UserModel::class)->find($userId) ?? [];

        $db     = \Config\Database::connect();
        $detail = $db->table('customer_details')
                     ->where('user_id', $userId)
                     ->get()
                     ->getRowArray() ?? [];

        unset($detail['id']);
        $data = array_merge($detail, $user);

        return view('customer/account', ['user' => $data]);
    }

    public function updateInfo()
    {
        $userId = session()->get('user_id');

        $rules = [
            'first_name' => 'required|min_length[2]|max_length[100]',
            'last_name'  => 'required|min_length[2]|max_length[100]',
            'phone'      => 'permit_empty|max_length[20]',
            'address'    => 'permit_empty',
            'city'       => 'permit_empty|max_length[100]',
            'postal_code'=> 'permit_empty|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'errors'  => service('validation')->getErrors(),
                'csrf_token' => csrf_hash(),
            ]);
        }

        $db = \Config\Database::connect();
        $db->table('customer_details')->where('user_id', $userId)->update([
            'first_name'  => $this->request->getPost('first_name'),
            'last_name'   => $this->request->getPost('last_name'),
            'phone'       => $this->request->getPost('phone') ?: 'N/A',
            'address'     => $this->request->getPost('address') ?: 'N/A',
            'city'        => $this->request->getPost('city') ?: 'N/A',
            'postal_code' => $this->request->getPost('postal_code') ?: 'N/A',
        ]);

        session()->set('full_name', trim(
            $this->request->getPost('first_name') . ' ' . $this->request->getPost('last_name')
        ));

        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Profile updated successfully.',
            'csrf_token' => csrf_hash(),
        ]);
    }

    public function updatePhoto()
    {
        $userId = session()->get('user_id');
        $file   = $this->request->getFile('profilePhoto');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'No valid file uploaded.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($file->getMimeType(), $allowedTypes)) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'Invalid file type. Only JPG, PNG, and GIF are allowed.',
                'csrf_token' => csrf_hash(),
            ]);
        }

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
            $db = \Config\Database::connect();
            $db->table('customer_details')->where('user_id', $userId)->update(['profile_image' => $newName]);
            session()->set('profile_image', $newName);

            return $this->response->setJSON([
                'success'    => true,
                'message'    => 'Profile photo updated successfully.',
                'filename'   => $newName,
                'csrf_token' => csrf_hash(),
            ]);
        }

        return $this->response->setJSON([
            'success'    => false,
            'message'    => 'Failed to upload profile photo.',
            'csrf_token' => csrf_hash(),
        ]);
    }

    public function changePassword()
    {
        $userId = session()->get('user_id');

        $currentPassword = (string) $this->request->getPost('current_password');
        $newPassword     = (string) $this->request->getPost('new_password');
        $confirmPassword = (string) $this->request->getPost('confirm_password');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'All password fields are required.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $userModel = model(UserModel::class);
        $user      = $userModel->find($userId);

        if (!$user || empty($user['password'])) {
            return $this->response->setJSON([
                'success'    => false,
                'message'    => 'User not found.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        if (!password_verify($currentPassword, (string) $user['password'])) {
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
                'message'    => 'Password must be at least 6 characters long.',
                'csrf_token' => csrf_hash(),
            ]);
        }

        $userModel->update($userId, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return $this->response->setJSON([
            'success'    => true,
            'message'    => 'Password changed successfully.',
            'csrf_token' => csrf_hash(),
        ]);
    }
}
