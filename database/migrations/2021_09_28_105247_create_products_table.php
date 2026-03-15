<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partners');
            $table->foreignId('company_id')->constrained('companies');
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('parent_id')->nullable()->constrained('products');
            $table->string('name', 750);
            $table->string('slug');
            $table->float('discount_price', 10)->default(0);
            $table->float('price', 10)->default(0);
            $table->integer('quantity')->default(0);
            $table->string('code');
            $table->string('family_code');
            $table->string('barcode');
            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->boolean('approved')->default(0);
            $table->bigInteger('position');
            $table->timestamps();
            $table->softDeletes();

            $table->index('code');
            $table->index('barcode');
            $table->index('name');
            $table->index('slug');
            $table->index('approved');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
