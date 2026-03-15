<?php

namespace Productor\Commandor\Console;

use Productor\Commandor\Console\BaseCommand as Command;
use Productor\Commandor\Executor;
use Illuminate\Console\ConfirmableTrait;

class CommandorCommand extends Command
{
    use ConfirmableTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'commandor {--force : Force the operation to run when in production}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run the commands';

    /**
     * The commandor instance.
     *
     * @var \Productor\Commandor\Executor
     */
    protected $executor;

    /**
     * Create a new commandor command instance.
     *
     * @param  \Productor\Commandor\Executor  $executor
     * @param  \Illuminate\Contracts\Events\Dispatcher  $dispatcher
     * @return void
     */
    public function __construct(Executor $executor)
    {
        parent::__construct();

        $this->executor = $executor;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        if (! $this->confirmToProceed()) {
            return 1;
        }

        $this->executor->setOutput($this->output)
            ->run($this->getCommandorPath());

        return 0;
    }
}
