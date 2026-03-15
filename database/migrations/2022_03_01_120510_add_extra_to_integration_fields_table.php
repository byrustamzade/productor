<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddExtraToIntegrationFieldsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->modifyIntegrationFieldTypeEnum([
            'default',
            'image',
            'category',
            'brand',
            'variants',
            'gender',
            'option',
            'extra',
        ]);

        Schema::table('products', function (Blueprint $table) {
            $table->json('extra')->after('long_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->modifyIntegrationFieldTypeEnum([
            'default',
            'image',
            'category',
            'brand',
            'variants',
            'gender',
            'option',
        ]);

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('extra');
        });
    }

    private function modifyIntegrationFieldTypeEnum(array $allowedValues)
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $values = implode("','", $allowedValues);
        DB::statement(
            "ALTER TABLE `integration_fields` MODIFY `type` ENUM('{$values}') NOT NULL"
        );
    }
}
