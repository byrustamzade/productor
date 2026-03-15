<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUpdateTimeToIntegrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('integrations', function (Blueprint $table) {
            $table->enum('stock_update_time', array_keys(\App\Models\Integration::UPDATE_TIME))
                ->default('every_30_minutes')
                ->after('multi_page');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('integrations', function (Blueprint $table) {
            $table->dropColumn('stock_update_time');
        });
    }
}
