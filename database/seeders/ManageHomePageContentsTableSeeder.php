<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ManageHomePageContentsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('manage_home_page_contents')->delete();
        
        \DB::table('manage_home_page_contents')->insert(array (
            0 => 
            array (
                'id' => 1,
                'banner_section_heading' => 'Inovative Packaging To Enhance Brands',
                'banner_section_content' => '<p>At Teamwork Packages, we put our industry expertise to develop a worthy end product that boasts quality and credibility of our clients.</p>',
                'banner_side_square_image' => 'admin_panel/services/home_cms/banner_1743053049.jpg',
                'quality_percentage_unit' => 95,
                'sustainable_percentage_unit' => 93,
                'design_percentage_unit' => 95,
                'about_us_section_heading' => 'High-Quality Packaging Solutions',
                'about_us_section_content' => '<p>Teamwork Packages delivers premium-quality printing and packaging services to a broad clientele of Pakistan\'s top-notch brands and FMCGs. Offering a wide range of solutions, including offset printing, design, and finishing services, Teamwork has established itself as a leader in the packaging industry through its use of ultramodern technology and unmatched creativity. We print product packaging, cartons, and boxes of all shapes, sizes, and technical complexity, as well as brochures, leaflets, flyers, and point-of-sale materials. Our highly knowledgeable team ensures consistent support and effective communication throughout the process—from concept to product creation—to ensure your vision is reflected in the final outcome.</p>',
                'about_us_section_image' => 'admin_panel/services/home_cms/about_us_1743053049.png',
                'why_us_section_heading' => 'What Sets Us Apart',
                'why_us_section_content' => '<p>While the printing and packaging industry is progressing dynamically with technology evolution, Teamwork sets itself apart from the hoard through its exceptional services and core values.&nbsp;</p>',
                'why_us_section_image' => 'admin_panel/services/home_cms/why_us_1743053049.jpg',
                'our_service_section_heading' => 'END TO END SERVICES FOR A VISIONARY PRODUCT',
                'our_service_section_content' => '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-03 07:05:07',
            ),
        ));
        
        
    }
}