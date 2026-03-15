<?php

namespace Database\Seeders\Voyager;

use Illuminate\Database\Seeder;
use TCG\Voyager\Models\Menu;
use TCG\Voyager\Models\MenuItem;

class MenuItemsTableSeeder extends Seeder
{
    /**
     * Auto generated seed file.
     *
     * @return void
     */
    public function run()
    {
        $menu = Menu::where('name', 'admin')->firstOrFail();

        $toolsMenuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.tools'),
            'url' => '',
        ]);
        if (!$toolsMenuItem->exists) {
            $toolsMenuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-tools',
                'color' => null,
                'parent_id' => null,
                'order' => 9,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.users'),
            'url' => '',
            'route' => 'voyager.users.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-person',
                'color' => null,
                'parent_id' => $toolsMenuItem->id,
                'order' => 3,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.roles'),
            'url' => '',
            'route' => 'voyager.roles.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-lock',
                'color' => null,
                'parent_id' => $toolsMenuItem->id,
                'order' => 2,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.menu_builder'),
            'url' => '',
            'route' => 'voyager.menus.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-list',
                'color' => null,
                'parent_id' => $toolsMenuItem->id,
                'order' => 10,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.compass'),
            'url' => '',
            'route' => 'voyager.compass.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-compass',
                'color' => null,
                'parent_id' => $toolsMenuItem->id,
                'order' => 12,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.bread'),
            'url' => '',
            'route' => 'voyager.bread.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-bread',
                'color' => null,
                'parent_id' => $toolsMenuItem->id,
                'order' => 13,
            ])->save();
        }

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $menu->id,
            'title' => __('voyager::seeders.menu_items.settings'),
            'url' => '',
            'route' => 'voyager.settings.index',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-settings',
                'color' => null,
                'parent_id' => null,
                'order' => 14,
            ])->save();
        }

        $vueMenu = Menu::where('name', 'vue_admin')->firstOrFail();

        $menuItem = MenuItem::firstOrNew([
            'menu_id' => $vueMenu->id,
            'title' => __('voyager::seeders.menu_items.dashboard'),
            'url' => '',
            'route' => 'voyager.dashboard',
        ]);
        if (!$menuItem->exists) {
            $menuItem->fill([
                'target' => '_self',
                'icon_class' => 'voyager-boat',
                'color' => null,
                'parent_id' => null,
                'order' => 1,
            ])->save();
        }

        $menu_items = array(
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Products",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-leaf",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 2,
                "route" => "products.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Integration",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-paw",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 2,
                "route" => "integrations.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Integration fields",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-receipt",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 3,
                "route" => "integration-fields.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Companies",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-tv",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 4,
                "route" => "companies.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Partners",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-plug",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 5,
                "route" => "partners.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Brands",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-play",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 5,
                "route" => "brands.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Variants",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-star-half",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 6,
                "route" => "variants.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Categories",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-list",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 7,
                "route" => "categories.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Genders",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-people",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 8,
                "route" => "genders.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Features",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-whale",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 9,
                "route" => "features.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "Company categories",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-categories",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 10,
                "route" => "company-categories.index",
                "parameters" => 'null',
            ),
            array(
                "menu_id" => $vueMenu->id,
                "title" => "XML url checker",
                "url" => "",
                "target" => "_self",
                "icon_class" => "voyager-activity",
                "color" => "#000000",
                "parent_id" => null,
                "order" => 11,
                "route" => "url-checker.index",
                "parameters" => 'null',
            ),
        );

        foreach ($menu_items as $menu_row) {
            MenuItem::updateOrCreate($menu_row);
        }
    }
}
