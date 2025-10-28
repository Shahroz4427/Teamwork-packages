<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class EmailsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('emails')->delete();
        
        \DB::table('emails')->insert(array (
            0 => 
            array (
                'id' => 1,
                'email' => 'info@teamworkpackages.com',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-02 08:11:30',
            ),
        ));
        
        
    }
}