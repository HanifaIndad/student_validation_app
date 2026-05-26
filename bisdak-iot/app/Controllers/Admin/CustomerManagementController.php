<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerManagementController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    private function json(array $payload): \CodeIgniter\HTTP\Response
    {
        return $this->response->setJSON(
            array_merge($payload, ['csrf_token' => csrf_hash()])
        );
    }

    public function customerManagement()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('/unauthorized');
        }

        $customers = $this->userModel
            ->where('role', 'customer')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Merge customer_details into each row
        $db = \Config\Database::connect();
        foreach ($customers as &$customer) {
            $detail   = $db->table('customer_details')->where('user_id', $customer['id'])->get()->getRowArray();
            if ($detail) { unset($detail['id']); }
            $customer = array_merge($customer, $detail ?? []);
        }
        unset($customer);

        return view('admin/manage-users/customer-management', [
            'activeMenu' => 'customers',
            'customers'  => $customers,
        ]);
    }

    public function view($userId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $customer = $this->userModel->find($userId);

        if ($customer) {
            $db     = \Config\Database::connect();
            $detail = $db->table('customer_details')->where('user_id', $userId)->get()->getRowArray();
            if ($detail) { unset($detail['id']); }
            $customer = array_merge($customer, $detail ?? []);
            unset($customer['password']);

            return $this->json([
                'success' => true,
                'data'    => $customer
            ]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Customer not found'
        ]);
    }

    public function updateStatus($userId)
    {
        if (session()->get('role') !== 'admin') {
            return $this->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
        }

        $status = $this->request->getPost('status');

        if ($this->userModel->update($userId, ['is_active' => $status])) {
            return $this->json([
                'success' => true,
                'message' => 'Customer status updated successfully'
            ]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Failed to update customer status'
        ]);
    }

}
