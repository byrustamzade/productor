<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Database\Seeder;

class OauthClientsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Artisan::call('passport:install');
        Artisan::call('passport:client --name=CourierOauth --password --provider=partners --redirect_uri=https://prou.az --user_id=' . NULL);
    }
}
