<?php

namespace Database\Seeders\Voyager;

use Illuminate\Database\Seeder;
use TCG\Voyager\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file.
     */
    public function run()
    {
        $keys = [
            'browse_admin',
            'browse_bread',
            'browse_database',
            'browse_media',
            'browse_compass',
        ];

        foreach ($keys as $key) {
            Permission::firstOrCreate([
                'key' => $key,
                'table_name' => null,
            ]);
        }

        Permission::generateFor('menus');

        Permission::generateFor('roles');

        Permission::generateFor('users');

        Permission::generateFor('products');

        Permission::generateFor('integrations');

        Permission::generateFor('integration-fields');

        Permission::generateFor('companies');

        Permission::generateFor('partners');

        Permission::generateFor('brands');

        Permission::generateFor('variants');

        Permission::generateFor('categories');

        Permission::generateFor('company-categories');

        Permission::generateFor('genders');

        Permission::generateFor('features');

        Permission::generateFor('settings');

        Permission::generateFor('url-checker');
    }
}
