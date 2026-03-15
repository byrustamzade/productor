<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductGenderMoversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_gender_movers', function (Blueprint $table) {
            $table->string('unique_id');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('gender_id')->constrained('genders');

            $table->unique(['product_id', 'gender_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_gender_movers');
    }
}
