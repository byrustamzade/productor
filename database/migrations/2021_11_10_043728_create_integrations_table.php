<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIntegrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('integrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->unique()->constrained('companies');
            $table->text('image_base_url')->nullable();
            $table->json('links')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('login_type')->nullable();
            $table->text('token')->nullable();
            $table->json('documents')->nullable();
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(0);
            $table->boolean('validated')->default(0);
            $table->json('options')->nullable();
            $table->enum('type', [
                'xml',
                'api'
            ])
                ->default('xml');
            $table->boolean('multi_page')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('integrations');
    }
}
