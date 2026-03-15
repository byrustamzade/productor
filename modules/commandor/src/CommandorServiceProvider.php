<?php

namespace Productor\Commandor;

use Productor\Commandor\Console\CommandorCommand;
use Illuminate\Support\ServiceProvider;
use Productor\Commandor\Console\CommandorMakeCommand;

class CommandorServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->commands([
            CommandorMakeCommand::class,
            CommandorCommand::class
        ]);

        $this->publishes([
            __DIR__ . '/../database/migrations/' => database_path('migrations')
        ], 'commandor_migrations');
    }
}
