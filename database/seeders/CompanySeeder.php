<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $partner = Partner::where('username', 'brendfoni')->first();
        $companies = [
            [
                'partner_id' => $partner->id,
                'name' => 'alberto_guardiano',
                'description' => 'Alberto Guardiano',
                'is_active' => 1
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'curly',
                'description' => 'Curly',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'online_taki',
                'description' => 'Online taki',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'carmen',
                'description' => 'Carmen',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'butik_buruc',
                'description' => 'Butik buruc',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'lescon',
                'description' => 'Lescon',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'shaiqa',
                'description' => 'Shaiqa',
                'is_active' => 1,
            ],
            [
                'partner_id' => $partner->id,
                'name' => 'trendyol',
                'description' => 'Trendyol',
                'is_active' => 1,
            ],
        ];

        foreach ($companies as $company) {
            Company::updateOrCreate($company);
        }
    }
}
