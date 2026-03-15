<?php

namespace Database\Seeders;

use App\Models\IntegrationField;
use Illuminate\Database\Seeder;

class IntegrationFieldsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fields = [
            'name' => 'default',
            'brand' => 'brand',
            'short_description' => 'default',
            'long_description' => 'default',
            'categories' => 'category',
            'images' => 'image',
            'variants' => 'variants',
            'quantity' => 'default',
            'code' => 'default',
            'family_code_index' => 'default',
            'barcode' => 'default',
            'price' => 'default',
            'discount_price' => 'default',
            'color' => 'option',
            'size' => 'option',
            'gender' => 'gender',
        ];
        $notInApi = [
            'product',
            'products',
            'variants'
        ];

        foreach ($fields as $key => $value) {
            $content = [
                'key' => $key,
                'display_name' => ucfirst(str_replace("_", " ", $key)),
                'type' => $value,
                'is_active' => 1
            ];
            if (!in_array($key, $notInApi)) {
                $content['api_show'] = 1;
            }
            IntegrationField::create($content);
        }
    }
}
