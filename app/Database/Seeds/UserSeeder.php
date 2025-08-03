<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Daftar user yang ingin ditambahkan
        $users = [
            [
                'username' => 'admin',
                'password' => 'admin123',
                'name'     => 'Admin Utama',
                'role'     => 'admin',
            ],
            [
                'username' => 'user',
                'password' => 'user123',
                'name'     => 'User Pendataan',
                'role'     => 'user',
            ],
        ];

        $userModel = new UserModel();

        foreach ($users as $user) {
            // Cek apakah user sudah ada di database berdasarkan username
            $existingUser = $userModel->where('username', $user['username'])->first();

            // Jika user belum ada, maka tambahkan data baru
            if (!$existingUser) {
                // Password akan di-hash otomatis oleh UserModel berkat beforeInsert
                $userModel->insert($user);
                echo "User '" . $user['username'] . "' berhasil ditambahkan.\n";
            } else {
                echo "User '" . $user['username'] . "' sudah ada. Dilewati.\n";
            }
        }
    }
}