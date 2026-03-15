<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductFamiliesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_families', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('brand_id')->constrained('brands');
            $table->string('name', 750);
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('parent_id')->nullable()->constrained('products');
            $table->timestamps();

            $table->index('name');
            $table->unique(['company_id', 'brand_id', 'name', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_families');
    }
}
