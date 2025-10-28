<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('services')->delete();

        \DB::table('services')->insert(array(
            0 =>
            array(
                'id' => 1,
                'name' => 'Press',
                'banner' => '67e4d9e0141e8.jpg',
                'main_heading' => 'END TO END SERVICES FOR A VISIONARY PRODUCT',
                'main_content' => '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>',
                'home_page_image' => '67e4d9e014a29.webp',
                'home_page_image_hover_text' => '<p>Services to print through Offset method are available and multicolor printing machines are installed. Folding Cartons and POS materials are produced on Offset Printing machines. Printing multi colors with different inline coating options, as per desire of the customer, is available for better results.&nbsp;</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:32:08',
            ),
            1 =>
            array(
                'id' => 2,
                'name' => 'Pre-Press',
                'banner' => '686526ea1b689.jpg',
                'main_heading' => 'END TO END SERVICES FOR A VISIONARY PRODUCT',
                'main_content' => '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>',
                'home_page_image' => '686526ea1b996.jpg',
                'home_page_image_hover_text' => '<p>All actions prior to the beginning of bulk production — including design preparation, modification, enhancement, and changes to the presented design up to initial proofing — are carried out in the Pre-Press department.</p>',
                'created_at' => '2025-07-02 12:32:42',
                'updated_at' => '2025-07-02 13:16:19',
            ),
            2 =>
            array(
                'id' => 3,
                'name' => 'Offset Printing',
                'banner' => '67e4de1ba1da7.jpg',
                'main_heading' => 'END TO END SERVICES FOR A VISIONARY PRODUCT',
                'main_content' => '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>',
                'home_page_image' => '67e4de1ba2210.jpg',
                'home_page_image_hover_text' => '<p>For quality printing, our services include state-of-the-art multi-color Heidelberg printing presses with coating features. These offset printing machines enable us to ensure high productivity, excellent print quality, and minimal make-ready time.</p>',
                'created_at' => '2025-03-27 05:11:55',
                'updated_at' => '2025-07-03 05:31:59',
            ),
            3 =>
            array(
                'id' => 4,
                'name' => 'Post Press / Finishing',
                'banner' => '67e4df0d48af7.jpg',
                'main_heading' => 'END TO END SERVICES FOR A VISIONARY PRODUCT',
                'main_content' => '<p>We offer the widest range of modern printing and packaging solutions that not only add the oomph factor to your product but speak volumes about the creative process that goes behind Improving the experience of your consumers. At Teamwork Packages, we put our industry expertise to develop a worthy end product that boast quality and credibility of our clients. We integrate creativity and tech savviness with modern trends through our trendy designs and modern printing solutions to provide the most sustainable and impactful packaging solution for clients spread across several industries. We offer services in 3 broad categories.</p>',
                'home_page_image' => '67e4df0d48f34.jpg',
                'home_page_image_hover_text' => '<p>For folding cartons and POS materials, we offer facilities for laminating, hot foil stamping, and die cutting. Our automatic high-speed cutting and creasing machines, equipped with stripping units, help ensure timely delivery of products.</p>',
                'created_at' => '2025-03-27 05:15:57',
                'updated_at' => '2025-07-03 05:31:41',
            ),
        ));
    }
}
