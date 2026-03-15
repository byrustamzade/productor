<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use Illuminate\Console\Command;

class EveryHourAtFortyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:hourly-at-forty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs for every hour at 40.';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_hour_at_forty');

        return 0;
    }
}
