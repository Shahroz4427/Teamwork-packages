<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BannersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('banners')->delete();
        
        \DB::table('banners')->insert(array (
            0 => 
            array (
                'id' => 1,
                'page_name' => 'home',
                'banner_image' => '6864e39b3ddaa.webp',
                'created_at' => '2025-03-27 05:21:31',
                'updated_at' => '2025-07-02 07:45:31',
            ),
            1 => 
            array (
                'id' => 2,
                'page_name' => 'about',
                'banner_image' => '67e4e06c4df2e.jpg',
                'created_at' => '2025-03-27 05:21:48',
                'updated_at' => '2025-03-27 05:21:48',
            ),
            2 => 
            array (
                'id' => 3,
                'page_name' => 'careers',
                'banner_image' => '6864cb77206a4.jpg',
                'created_at' => '2025-03-27 05:22:26',
                'updated_at' => '2025-07-02 06:02:31',
            ),
            3 => 
            array (
                'id' => 4,
                'page_name' => 'contact',
                'banner_image' => '67e4e0a35d344.jpg',
                'created_at' => '2025-03-27 05:22:43',
                'updated_at' => '2025-03-27 05:22:43',
            ),
        ));
        
        
    }
}