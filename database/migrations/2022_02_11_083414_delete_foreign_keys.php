<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteForeignKeys extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_images', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['image_id']);
        });

        Schema::table('product_genders', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['gender_id']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
        });

        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['category_id']);
        });

        Schema::table('product_families', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['parent_id']);
            $table->dropForeign(['brand_id']);
            $table->dropForeign(['company_id']);
        });

        Schema::table('product_image_movers', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['image_id']);
        });

        Schema::table('product_gender_movers', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['gender_id']);
        });

        Schema::table('product_variant_movers', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['variant_id']);
        });

        Schema::table('product_category_movers', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['category_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
