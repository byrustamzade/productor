<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feature;

class FeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $features = [
            [
                'name' => 'Color',
                'key' => 'color',
                'position' => 1
            ],
            [
                'name' => 'Size',
                'key' => 'size',
                'position' => 2
            ]
        ];

        foreach ($features as $feature) {
            Feature::create($feature);
        }
    }
}
