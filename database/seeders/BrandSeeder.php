<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\IntegrationField;
use Illuminate\Database\Seeder;
use App\Models\Company;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            Brand::updateOrCreate([
                'company_id' => $company->id,
                'name' => $company->name,
                'description' => $company->description,
                'is_active' => 1
            ]);
        }
    }
}
