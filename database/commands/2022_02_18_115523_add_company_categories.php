<?php

use Productor\Commandor\Commandor;

class AddCompanyCategories extends Commandor
{
    /**
     * Run the command.
     *
     * @return void
     */
    public function up()
    {
        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\Voyager\\PermissionsTableSeeder'
        ]);

        Artisan::call('db:seed', [
            '--class' => 'Database\\Seeders\\Voyager\\MenuItemsTableSeeder'
        ]);
    }
}
