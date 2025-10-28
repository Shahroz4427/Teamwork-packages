<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class GlobalTagsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('global_tags')->delete();
        
        \DB::table('global_tags')->insert(array (
            0 => 
            array (
                'id' => 6,
                'name' => 'Creative Solutions',
                'created_at' => '2025-04-04 09:07:49',
                'updated_at' => '2025-07-02 07:57:52',
            ),
            1 => 
            array (
                'id' => 7,
                'name' => 'Customer Satisfaction',
                'created_at' => '2025-04-04 09:07:57',
                'updated_at' => '2025-07-02 07:57:57',
            ),
            2 => 
            array (
                'id' => 8,
                'name' => 'Offers Significant Value',
                'created_at' => '2025-04-04 09:08:05',
                'updated_at' => '2025-04-04 09:08:05',
            ),
            3 => 
            array (
                'id' => 9,
                'name' => 'Continuous Improvement',
                'created_at' => '2025-04-04 09:08:13',
                'updated_at' => '2025-04-04 09:08:13',
            ),
            4 => 
            array (
                'id' => 10,
                'name' => 'Conserving Natural Resources',
                'created_at' => '2025-04-04 09:08:23',
                'updated_at' => '2025-04-04 09:08:23',
            ),
            5 => 
            array (
                'id' => 12,
                'name' => 'Innovative Packaging',
                'created_at' => '2025-04-04 11:58:45',
                'updated_at' => '2025-04-04 11:58:45',
            ),
        ));
        
        
    }
}