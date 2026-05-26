<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $db = \Config\Database::connect();

        $users = [
            [
                'username'  => 'admin',
                'email'     => 'admin@bisdak.com',
                'password'  => password_hash('admin123', PASSWORD_DEFAULT),
                'role'      => 'admin',
                'is_active' => 1,
                'detail'    => ['first_name' => 'Admin', 'last_name' => 'User', 'table' => 'admin_details'],
            ],
        ];

        foreach ($users as $user) {
            $detail = $user['detail'] ?? null;
            unset($user['detail']);

            $existing = $userModel->where('email', $user['email'])->first();
            if (! $existing) {
                $userModel->skipValidation(true);
                $newId = $userModel->insert($user, true);
                if ($newId && $detail) {
                    $db->table($detail['table'])->insert([
                        'user_id'    => $newId,
                        'first_name' => $detail['first_name'],
                        'last_name'  => $detail['last_name'],
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }
    }
}
