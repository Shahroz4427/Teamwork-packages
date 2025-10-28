<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TrustedBrandsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('trusted_brands')->delete();
        
        \DB::table('trusted_brands')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Colgate',
                'image' => 'admin_panel/services/brands/1743052766_67e4dfde172d3.png',
                'created_at' => '2025-03-27 05:19:26',
                'updated_at' => '2025-03-27 05:19:26',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'CandyLand',
                'image' => 'admin_panel/services/brands/1743052782_67e4dfee696e7.png',
                'created_at' => '2025-03-27 05:19:42',
                'updated_at' => '2025-03-27 05:19:42',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Imtiaz',
                'image' => 'admin_panel/services/brands/1743052805_67e4e0050eb30.png',
                'created_at' => '2025-03-27 05:20:05',
                'updated_at' => '2025-03-27 05:20:05',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'EU',
                'image' => 'admin_panel/services/brands/1743052820_67e4e01454631.png',
                'created_at' => '2025-03-27 05:20:20',
                'updated_at' => '2025-03-27 05:20:20',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Bisconni',
                'image' => 'admin_panel/services/brands/1743052840_67e4e0289a767.png',
                'created_at' => '2025-03-27 05:20:40',
                'updated_at' => '2025-03-27 05:20:40',
            ),
            5 => 
            array (
                'id' => 26,
                'name' => 'A1014',
                'image' => 'admin_panel/services/brands/1743772591_67efdbaf4cbf6.png',
                'created_at' => '2025-04-04 13:16:04',
                'updated_at' => '2025-04-04 13:16:31',
            ),
        ));
        
        
    }
}