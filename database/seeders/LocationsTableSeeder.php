<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LocationsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('locations')->delete();
        
        \DB::table('locations')->insert(array (
            0 => 
            array (
                'id' => 1,
                'location' => '136-137, Korangi Industrial Area,Sector-23, Karachi, Pakistan',
                'hours_of_operations' => 'Everyday 08:00 AM - 07:00 PM',
                'created_at' => '2025-03-27 04:42:14',
                'updated_at' => '2025-07-02 08:04:16',
            'map_embed_html' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14483.31871786812!2d67.09953562691985!3d24.835497597124206!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33bbe028aa4ab%3A0x64825af4ae084ca9!2sTeamwork%20Packages%20(Private)%20Limited!5e0!3m2!1sen!2s!4v1743768392926!5m2!1sen!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
            ),
        ));
        
        
    }
}