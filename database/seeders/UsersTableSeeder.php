<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Super Admin',
                'email' => 'admin@info.com',
                'email_verified_at' => NULL,
                'password' => '$2y$10$OUePcdEqaI/W88vQE2GYj.DQQTk68DaWNky8ZnX6ArwOPTlVrHTR6',
                'remember_token' => NULL,
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-03-27 04:42:14',
            ),
        ));
        
        
    }
}