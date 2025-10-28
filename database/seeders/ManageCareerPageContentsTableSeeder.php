<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManageCareerPageContentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('manage_career_page_contents')->delete();
        
        \DB::table('manage_career_page_contents')->insert(array (
            0 => 
            array (
                'id' => 1,
                'career_section_heading' => 'Careers at Teamwork Packages',
                'career_section_content' => '<p>We ensure that these are demonstrated on an everyday basis, as our focus remains not just on what we do, but also on how we do it!</p>',
                'work_with_us_heading' => 'A TEAM THAT BOASTS EXPERTISE',
                'work_with_us_content' => '<p>Our team of experienced professionals possess unparalleled skills and a knack of creativity that sets them apart from the rest. We believe in creating products that testify for our commitment and unending pursuit for 3 perfection. With over 30 years of experience in the printing and packaging industry, we believe in introducing n</p>',
                'work_with_us_image' => 'admin_panel/services/carrer_cms/work_with_us_1743053238.jpg',
                'work_with_us_environment_percentage' => '100',
                'work_with_us_activities_percentage' => '100',
                'work_with_us_facilities_percentage' => '100',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-03 05:16:18',
            ),
        ));
        
        
    }
}