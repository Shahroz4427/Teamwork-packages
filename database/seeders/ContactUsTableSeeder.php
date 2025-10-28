<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ContactUsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('contact_us')->delete();
        
        \DB::table('contact_us')->insert(array (
            0 => 
            array (
                'id' => 2,
                'name' => 'Griffith Odom',
                'email' => 'kapyso@mailinator.com',
                'mobile' => 'Quisquam incididunt',
                'subject' => 'Ipsa quae dolor off',
                'description' => 'Ipsam eum quia sequi',
                'created_at' => '2025-04-04 06:41:41',
                'updated_at' => '2025-04-04 06:41:41',
            ),
            1 => 
            array (
                'id' => 3,
                'name' => 'Shahroz Khan',
                'email' => 'shah.shahrozkhanshah@gmail.com',
                'mobile' => '03422987200',
                'subject' => 'Blanditiis ut rerum',
                'description' => 'testing',
                'created_at' => '2025-07-02 06:10:51',
                'updated_at' => '2025-07-02 06:10:51',
            ),
            2 => 
            array (
                'id' => 4,
                'name' => 'Shahroz Khan',
                'email' => 'admin@info.com',
                'mobile' => '03422987200',
                'subject' => 'Mollitia ut exceptur',
                'description' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.',
                'created_at' => '2025-07-02 06:11:26',
                'updated_at' => '2025-07-02 06:11:26',
            ),
            3 => 
            array (
                'id' => 5,
                'name' => 'Sheila Ross',
                'email' => 'xewunyjiv@mailinator.com',
                'mobile' => 'Ad amet consequatur',
                'subject' => 'Ipsum architecto dol',
                'description' => 'Qui qui in iure quid',
                'created_at' => '2025-07-03 13:36:42',
                'updated_at' => '2025-07-03 13:36:42',
            ),
        ));
        
        
    }
}