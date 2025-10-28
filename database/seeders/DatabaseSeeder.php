<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call(BannersTableSeeder::class);
        $this->call(ContactUsTableSeeder::class);
        $this->call(EmailsTableSeeder::class);
        $this->call(FaqsTableSeeder::class);
        $this->call(GlobalTagsTableSeeder::class);
        $this->call(LocationsTableSeeder::class);
        $this->call(ManageAboutPageContentsTableSeeder::class);
        $this->call(ManageCareerPageContentsTableSeeder::class);
        $this->call(ManageContactPageContentsTableSeeder::class);
        $this->call(ManageHomePageContentsTableSeeder::class);
        $this->call(ManagePercentageUnitsTableSeeder::class);
        $this->call(ManageSeoForPagesTableSeeder::class);
        $this->call(ManageServicePageContentsTableSeeder::class);
        $this->call(PhonesTableSeeder::class);
        $this->call(ServicesTableSeeder::class);
        $this->call(SubServicesTableSeeder::class);
        $this->call(TestimonialsTableSeeder::class);
        $this->call(TrustedBrandsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
    }
}
