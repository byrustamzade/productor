<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use App\Jobs\Rabbitmq\SendProductsJob;
use Illuminate\Console\Command;

class EveryFifteenMinutesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:fifteen-minutes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs every fifteen minutes.';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_fifteen_minutes');
        SendProductsJob::dispatch();
        return 0;
    }
}
