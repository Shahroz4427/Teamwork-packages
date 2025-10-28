<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PhonesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('phones')->delete();
        
        \DB::table('phones')->insert(array (
            0 => 
            array (
                'id' => 1,
                'phone_number' => '+92 21 35115606-07-08',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-02 08:05:41',
            ),
        ));
        
        
    }
}