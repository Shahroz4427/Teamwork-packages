<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class FaqsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('faqs')->delete();
        
        \DB::table('faqs')->insert(array (
            0 => 
            array (
                'id' => 1,
                'question' => 'Where Can I Find More Information?',
                'answer' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-03-27 04:42:14',
            ),
            1 => 
            array (
                'id' => 2,
                'question' => 'What Kinds of Payment Do You Accept?',
                'answer' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-03-27 04:42:14',
            ),
            2 => 
            array (
                'id' => 3,
                'question' => 'What Are Your Terms and Conditions?',
                'answer' => 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor. Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-03-27 04:42:14',
            ),
        ));
        
        
    }
}