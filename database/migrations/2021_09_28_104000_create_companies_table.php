<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained('partners');
            $table->string('name', 750);
            $table->string('username', 750)->nullable();
            $table->string('password', 750)->nullable();
            $table->text('description');
            $table->boolean('is_active')->default(0);
            $table->boolean('api_integration')->default(0);
            $table->integer('stock_limit')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('username');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
