<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = array(
            
            'name' => 'Juniorun Admin',
            'email' => 'admin@juniorun.com',
            'username' => 'juniorun_admin',
            'password' => password_hash('junioRun$2026', PASSWORD_BCRYPT),
            'role' => '1'
        );

        $this->db->table('users')->insert($data);
    }
}
