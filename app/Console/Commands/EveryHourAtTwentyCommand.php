<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use Illuminate\Console\Command;

class EveryHourAtTwentyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:hourly-at-twenty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs for every hour at 20.';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_hour_at_twenty');

        return 0;
    }
}
