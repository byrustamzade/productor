<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\Partner;

class PartnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $partners = Partner::all();
        if ($partners->isEmpty()) {
            $partner = [
                'name' => 'Brendfoni',
                'username' => 'brendfoni',
                'password' => Hash::make('secret'),
                'is_active' => 1
            ];
            Partner::create($partner);
        }
    }
}
