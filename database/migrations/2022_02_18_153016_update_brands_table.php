<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
        Schema::table('brands', function (Blueprint $table) {
            $table->unique(['name', 'company_id'], 'name_company_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropUnique(['name_company_unique']);
        });
        Schema::table('brands', function (Blueprint $table) {
            $table->unique(["name"]);
        });
    }
}
