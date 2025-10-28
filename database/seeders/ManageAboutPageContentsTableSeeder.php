<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManageAboutPageContentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('manage_about_page_contents')->delete();
        
        \DB::table('manage_about_page_contents')->insert(array (
            0 => 
            array (
                'id' => 1,
                'our_story_section_heading' => 'ABOUT TEAMWORK',
                'our_story_section_content' => '<p>Teamwork Packages delivers premium quality printing and packaging services to a broad clientele of Pakistan\'s top notch brands and FMCGs. Offering a wide range of services including offset printing as well as design and other finishing services, Teamwork has established itself as an industry leader in the packaging industry with its use of ultramodern technology and unparalleled creativity. We print product packaging, cartons and boxes of all shapes, sizes and technical complexity, as well as brochures, leaflets, flyers, and point of sales materials. Our highly knowledgeable team of experts ensure that you are supported and efficiently communicated with throughout the process of concept to product creation to ascertain that your vision reflects in our final product.</p>',
                'our_story_section_square_image' => 'admin_panel/services/about_cms/1743053197_our_story_section_square_image.webp',
                'our_story_section_rectangular_image' => 'admin_panel/services/about_cms/1743053197_our_story_section_rectangular_image.webp',
                'what_we_do_section_heading' => 'Innovative Solutions for Industry Evolution',
                'what_we_do_section_content' => '<p>We envision being a value added partner to our clientele not just by dealing the additional costs but contributing effectively to the product value through our intelligent and creative services. We also aim to contribute towards the dynamical evolution of the industry by introducing cost effective, brisk and qualitative solutions.</p>',
                'what_we_do_section_image' => 'admin_panel/services/about_cms/1743053197_what_we_do_section_image.jpg',
                'what_we_do_section_quality_percentage' => 95,
                'what_we_do_section_sustainable_percentage' => 93,
                'what_we_do_section_design_percentage' => 90,
                'why_us_section_heading' => 'Our Vision Mission And History',
            'why_us_section_content' => '<p>Teamwork Packages (Private) Limited was established in 1986 by Luengot Rasheed Sheikh. For over three decades, Teamwork Packages has remained committed to delivering top-notch packaging and printing solutions to the industry. What began as the vision of an ambitious man has evolved into a leading packaging and printing firm, backed by a dedicated team of professionals and a loyal clientele that places complete trust in our services.</p>',
                'why_us_section_image' => 'admin_panel/services/about_cms/1743053197_why_us_section_image.jpg',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-03 07:01:54',
            ),
        ));
        
        
    }
}