<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'   => 'admin',
                'full_name'  => 'System Administrator',
                'email'      => 'admin@aimeesystem.test',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'registrar',
                'full_name'  => 'Head Registrar',
                'email'      => 'registrar@aimeesystem.test',
                'password'   => password_hash('registrar123', PASSWORD_DEFAULT),
                'role'       => 'registrar',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}