<?php

namespace Productor\Commandor\Console;

use Productor\Commandor\CommandorCreator;
use Productor\Commandor\Console\BaseCommand as Command;
use Illuminate\Support\Composer;
use Illuminate\Support\Str;

class CommandorMakeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:commandor {name : The name of the commandor}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new commander file';

    /**
     * The Composer instance.
     *
     * @var \Productor\Commandor\CommandorCreator
     */
    protected $creator;

    /**
     * The Composer instance.
     *
     * @var \Illuminate\Support\Composer
     */
    protected $composer;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(CommandorCreator $creator, Composer $composer)
    {
        parent::__construct();

        $this->creator = $creator;
        $this->composer = $composer;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        // It's possible for the developer to specify the tables to modify in this
        // schema operation. The developer may also specify if this table needs
        // to be freshly created so we can create the appropriate migrations.
        $name = Str::snake(trim($this->input->getArgument('name')));

        // Now we are ready to write the commandor out to disk. Once we've written
        // the migration out, we will dump-autoload for the entire framework to
        // make sure that the migrations are registered by the class loaders.
        $this->writeCommandor($name);

        $this->composer->dumpAutoloads();
    }

    /**
     * Write the commandor file to disk.
     *
     * @param string $name
     * @return string
     */
    protected function writeCommandor(string $name)
    {
        $file = $this->creator->create(
            $name, $this->getCommandorPath()
        );

        $this->line("<info>Created Commandor:</info> {$file}");
    }
}
