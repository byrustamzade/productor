<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use App\Jobs\Product\UpdateParentJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use App\Models\Company;

class EveryTwoHourCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:two-hour';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run every two hours.';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_2_hour');
        return Command::SUCCESS;
    }
}
