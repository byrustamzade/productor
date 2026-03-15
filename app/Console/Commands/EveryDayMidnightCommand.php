<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use Illuminate\Console\Command;

class EveryDayMidnightCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:midnight';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs every day midnight.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        IntegrateProductsJob::dispatch();
        return Command::SUCCESS;
    }
}
