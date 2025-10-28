<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManagePercentageUnitsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('manage_percentage_units')->delete();
        
        \DB::table('manage_percentage_units')->insert(array (
            0 => 
            array (
                'id' => 1,
                'quality_percentage_unit' => 97,
                'sustainable_percentage_unit' => 88,
                'design_percentage_unit' => 90,
                'created_at' => '2025-04-04 10:51:00',
                'updated_at' => '2025-04-04 11:56:14',
            ),
        ));
        
        
    }
}