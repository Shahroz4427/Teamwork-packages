<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestimonialsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('testimonials')->delete();
        
        \DB::table('testimonials')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'William Boar',
                'designation' => 'Client',
                'message' => 'We use Teamwork Packages for the majority of our print advertising needs. Pricing is very competitive and service is excellent. I appreciate the fact that any possible problem is discussed with me during the proofing process before our jobs are printed. Teamwork Packages continues to earn our business.',
                'rating' => 5,
                'profile_picture' => 'admin_panel/services/testimonial/1743052661_06-bearded-smiling-engineer-with-arms-crossed-on-ches-2021-09-24-02-50-50-utc-150x150.jpg',
                'created_at' => '2025-03-27 05:17:41',
                'updated_at' => '2025-07-03 07:17:05',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'John Doe',
                'designation' => 'Client',
                'message' => 'We have been using Teamwork Packages for our printing needs for the last 3 years. With Teamwork Packages, we are able to hand out our materials at top-notch quality. Their team have been the easiest to work with, especially when I have last minute changes or need something out quickly. I would absolutely recommend Teamwork Packages for any printing needs.',
                'rating' => 5,
                'profile_picture' => 'admin_panel/services/testimonial/1743052696_06-EWC24GN-150x150.jpeg',
                'created_at' => '2025-03-27 05:18:16',
                'updated_at' => '2025-07-03 07:15:10',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Jessica Fins',
                'designation' => 'Client',
                'message' => 'Teamwork Packages is more than a solid printer for my projects, but often works with me in deciding the best approach for my budget, desired output and delivery. They handle everything with proficiency. Teamwork Packages has become a partner in delivering best quality products on deadline to bring my creative concepts to life.',
                'rating' => 5,
                'profile_picture' => 'admin_panel/services/testimonial/1743052725_06-PCXJHSB-150x150.jpeg',
                'created_at' => '2025-03-27 05:18:45',
                'updated_at' => '2025-07-03 07:15:55',
            ),
        ));
        
        
    }
}