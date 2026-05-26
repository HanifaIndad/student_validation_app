<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class StaffController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // -------------------------------------------------------------------------
    // Helper: always include the fresh CSRF hash in every JSON response so the
    // global fetch interceptor in app_main can rotate the in-page token without
    // requiring a page reload.
    // -------------------------------------------------------------------------
    private function json(array $payload): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            array_merge($payload, ['csrf_token' => csrf_hash()])
        );
    }

    public function staffManagement()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $staffMembers = $this->userModel
            ->where('role', 'cashier')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Merge staff_details into each user row
        $db = \Config\Database::connect();
        foreach ($staffMembers as &$staff) {
            $detail = $db->table('staff_details')->where('user_id', $staff['id'])->get()->getRowArray();
            if ($detail) { unset($detail['id']); }
            $staff  = array_merge($staff, $detail ?? []);
        }
        unset($staff);

        return view('admin/manage-users/staff_management', [
            'activeMenu'   => 'staff_management',
            'staffMembers' => $staffMembers,
        ]);
    }

    public function save()
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized access']);
        }

        $firstName = trim($this->request->getPost('firstName') ?? '');
        $lastName  = trim($this->request->getPost('lastName') ?? '');
        $email     = trim($this->request->getPost('email') ?? '');
        $username  = trim($this->request->getPost('username') ?? $email);
        $password  = $this->request->getPost('password') ?: 'cashier1234';

        if (!$firstName || !$lastName) {
            return $this->json(['success' => false, 'message' => 'First name and last name are required']);
        }

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->json(['success' => false, 'message' => 'A valid email address is required']);
        }

        if (strlen($password) < 6) {
            return $this->json(['success' => false, 'message' => 'Password must be at least 6 characters']);
        }

        if ($this->userModel->where('email', $email)->first()) {
            return $this->json(['success' => false, 'message' => 'A user with that email already exists']);
        }

        $data = [
            'username'  => $username,
            'email'     => $email,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role'      => 'cashier',
            'is_active' => 1,
        ];

        $this->userModel->skipValidation(true);
        $newId = $this->userModel->insert($data, true);

        if ($newId) {
            $db = \Config\Database::connect();
            $db->table('staff_details')->insert([
                'user_id'    => $newId,
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'phone'      => $this->request->getPost('phone') ?? 'N/A',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            return $this->json(['success' => true, 'message' => 'Staff member added successfully']);
        }

        return $this->json([
            'success' => false,
            'message' => 'Failed to add staff member: ' . implode(', ', $this->userModel->errors())
        ]);
    }

    public function view($userId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized access']);
        }

        $staff = $this->userModel->find($userId);

        if (!$staff) {
            return $this->json(['success' => false, 'message' => 'Staff member not found']);
        }

        $db     = \Config\Database::connect();
        $detail = $db->table('staff_details')->where('user_id', $userId)->get()->getRowArray();
        if ($detail) { unset($detail['id']); }
        $staff  = array_merge($staff, $detail ?? []);

        unset($staff['password']);
        $staff['is_active'] = $staff['is_active'] == 1;

        return $this->json(['success' => true, 'data' => $staff]);
    }

    public function updateStatus($userId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json(['success' => false, 'message' => 'Unauthorized access']);
        }

        $status = $this->request->getPost('status');
        if (!in_array((string) $status, ['0', '1'], true)) {
            return $this->json(['success' => false, 'message' => 'Invalid status value']);
        }

        if ($this->userModel->update($userId, ['is_active' => (int) $status])) {
            return $this->json(['success' => true, 'message' => 'Status updated successfully']);
        }

        return $this->json(['success' => false, 'message' => 'Failed to update status']);
    }
}
