<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies');
            $table->string('original_url', 700);
            $table->text('s3_url')->nullable();
            $table->text('thumbnail_url')->nullable();
            $table->string('last_uploaded_url', 700)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('original_url');
            $table->index('last_uploaded_url');
            $table->unique(['company_id', 'original_url']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('images');
    }
}
