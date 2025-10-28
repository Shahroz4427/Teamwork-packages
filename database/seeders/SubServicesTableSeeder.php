<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SubServicesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('sub_services')->delete();
        
        \DB::table('sub_services')->insert(array (
            0 => 
            array (
                'id' => 1,
                'service_id' => 1,
                'name' => 'Printing Services',
                'image' => '67e4d9e015f95.webp',
                'text_on_hover' => '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            1 => 
            array (
                'id' => 2,
                'service_id' => 1,
                'name' => 'Design Services',
                'image' => '67e4d9e01769a.jpg',
                'text_on_hover' => '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest design solutions for you.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            2 => 
            array (
                'id' => 3,
                'service_id' => 1,
                'name' => 'Finishing Services',
                'image' => '67e4d9e01866b.jpg',
                'text_on_hover' => '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            3 => 
            array (
                'id' => 4,
                'service_id' => 1,
                'name' => 'Holographic Coating Services',
                'image' => '67e4de1ba6cfe.jpg',
                'text_on_hover' => '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>',
                'created_at' => '2025-03-27 05:11:55',
                'updated_at' => '2025-07-03 05:25:22',
            ),
            4 => 
            array (
                'id' => 5,
                'service_id' => 2,
                'name' => 'Printing Services',
                'image' => '67e4d9e015f95.webp',
                'text_on_hover' => '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            5 => 
            array (
                'id' => 6,
                'service_id' => 2,
                'name' => 'Design Services',
                'image' => '67e4d9e01769a.jpg',
                'text_on_hover' => '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest design solutions for you.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            6 => 
            array (
                'id' => 7,
                'service_id' => 2,
                'name' => 'Finishing Services',
                'image' => '67e4d9e01866b.jpg',
                'text_on_hover' => '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            7 => 
            array (
                'id' => 8,
                'service_id' => 2,
                'name' => 'Holographic Coating Services',
                'image' => '67e4de1ba6cfe.jpg',
                'text_on_hover' => '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>',
                'created_at' => '2025-03-27 05:11:55',
                'updated_at' => '2025-07-03 05:25:22',
            ),
            8 => 
            array (
                'id' => 9,
                'service_id' => 3,
                'name' => 'Printing Services',
                'image' => '67e4d9e015f95.webp',
                'text_on_hover' => '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            9 => 
            array (
                'id' => 10,
                'service_id' => 3,
                'name' => 'Design Services',
                'image' => '67e4d9e01769a.jpg',
                'text_on_hover' => '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest design solutions for you.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            10 => 
            array (
                'id' => 11,
                'service_id' => 3,
                'name' => 'Finishing Services',
                'image' => '67e4d9e01866b.jpg',
                'text_on_hover' => '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            11 => 
            array (
                'id' => 12,
                'service_id' => 3,
                'name' => 'Holographic Coating Services',
                'image' => '67e4de1ba6cfe.jpg',
                'text_on_hover' => '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>',
                'created_at' => '2025-03-27 05:11:55',
                'updated_at' => '2025-07-03 05:25:22',
            ),
            12 => 
            array (
                'id' => 13,
                'service_id' => 4,
                'name' => 'Printing Services',
                'image' => '67e4d9e015f95.webp',
                'text_on_hover' => '<p>Age old technique blended with modern technology set us apart in the realm of printing technology. Our multicolor, highly automated and most intelligent printing presses &amp; other printing machines ensure premium quality printing while saving time. Our contemporary printing and packaging facility in Karachi provides remarkable packaging solutions to make sure your brand stays in the spotlight. We help brands in maximizing their profits by providing a hassle free and sustainable industrial packaging solution.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            13 => 
            array (
                'id' => 14,
                'service_id' => 4,
                'name' => 'Design Services',
                'image' => '67e4d9e01769a.jpg',
                'text_on_hover' => '<p>It is imperative for a product to not only be of good use but to appeal to the customer while placed on a shelf in the market. This is where a good packaging design comes in to play. At Teamwork Packages, we offer end to end design solutions for your products making sure your vision reflects in the packaging concept whilst staying true to our values of delivery excellent and innovative designs. Our team of experienced packaging designers produce the trendiest design solutions for you.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            14 => 
            array (
                'id' => 15,
                'service_id' => 4,
                'name' => 'Finishing Services',
                'image' => '67e4d9e01866b.jpg',
                'text_on_hover' => '<p>No product is good unless treated thoroughly with a finishing process. The statement holds true especially for product packaging. Once the printing process completes, we ensure your product leaves us looking its finest, thus offering premium quality finishing services including, folding, paper cutting, creasing and stripping etc. using our highly automated and modern machinery.</p>',
                'created_at' => '2025-03-27 04:53:52',
                'updated_at' => '2025-07-03 05:26:40',
            ),
            15 => 
            array (
                'id' => 16,
                'service_id' => 4,
                'name' => 'Holographic Coating Services',
                'image' => '67e4de1ba6cfe.jpg',
                'text_on_hover' => '<p>Holographic coating technology is a cost-effective and environment friendly inline printing process that produces high-gloss, holographic effects through the use of UV coatings. It enhances the intensity of your printed piece while delivering sustainable benefits. By using UV inks and varnishes, there are no harmful VOCs emitted into the environment. In addition, it makes packaging more recyclable by eliminating the laminated metalized film used in traditional holographic substrates.</p>',
                'created_at' => '2025-03-27 05:11:55',
                'updated_at' => '2025-07-03 05:25:22',
            ),

        ));
        
        
    }
}