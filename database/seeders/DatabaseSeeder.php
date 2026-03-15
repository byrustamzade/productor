<?php

namespace Database\Seeders;

use Database\Seeders\Voyager\VoyagerDatabaseSeeder;
use Database\Seeders\Voyager\UsersTableSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(VoyagerDatabaseSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(PartnerSeeder::class);
        $this->call(IntegrationFieldsSeeder::class);
        $this->call(FeatureSeeder::class);
        $this->call(OauthClientsSeeder::class);
        $this->call(GenderSeeder::class);
        if (!app()->environment('production')) {
            $this->call(CompanySeeder::class);
            $this->call(BrandSeeder::class);
            $this->call(IntegrationSeeder::class);
        }
    }
}
