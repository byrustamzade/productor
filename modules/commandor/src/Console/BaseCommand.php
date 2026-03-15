<?php

namespace Productor\Commandor\Console;

use Illuminate\Console\Command;

class BaseCommand extends Command
{
    /**
     * Get the path to the commandor directory.
     *
     * @return string
     */
    protected function getCommandorPath()
    {
        return $this->laravel->databasePath().DIRECTORY_SEPARATOR.'commands';
    }
}
