<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Make sure user is logged in
        if (! session()->get('logged_in')) {
            return redirect()->to('/unauthorized');
        }

        // Allowed roles (can be multiple)
        $allowedRoles = $arguments ?? [];

        if (! in_array(session()->get('role'), $allowedRoles)) {
            return redirect()->to('/unauthorized');
        }
    }

    public function after(RequestInterface $request, $response, $arguments = null) {}
}
