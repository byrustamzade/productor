<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gender;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $genders = [
            [
                'name' => 'Erkek',
                'display_name' => 'Erkek',
                'slugged_display_name' => 'erkek',
                'slug' => 'erkek',
                'is_active' => 1,
            ],
            [
                'name' => 'Kadin',
                'display_name' => 'Kadın',
                'slugged_display_name' => 'kadin',
                'slug' => 'kadin',
                'is_active' => 1,
            ],
            [
                'name' => 'Cocuk',
                'display_name' => 'Çocuk',
                'slugged_display_name' => 'cocuk',
                'slug' => 'cocuk',
                'is_active' => 1,
            ]
        ];

        foreach ($genders as $gender) {
            Gender::updateOrCreate($gender);
        }
    }
}
