<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManageContactPageContentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('manage_contact_page_contents')->delete();
        
        \DB::table('manage_contact_page_contents')->insert(array (
            0 => 
            array (
                'id' => 1,
                'contact_us_section_heading' => 'Get In Touch',
                'contact_us_section_content' => '<p>We are offering a full range of printing, packaging, and customized solutions to a diverse set of clients using state-of-the-art technology and solutions across all business segments. We have an outstanding reputation as a high-quality printer whose customer service is second to none. The parameters of quality, speed, and service are the landmark of Teamwork since its inception.</p>',
                'contact_form_heading' => 'Leave A Message',
                'contact_form_content' => '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore</p>',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-03-28 09:50:22',
            ),
        ));
        
        
    }
}