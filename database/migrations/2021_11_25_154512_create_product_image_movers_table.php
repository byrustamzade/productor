<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImageMoversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_image_movers', function (Blueprint $table) {
            $table->string('unique_id');
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('image_id')->nullable()->constrained('images');

            $table->unique(['product_id', 'image_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_image_movers');
    }
}
