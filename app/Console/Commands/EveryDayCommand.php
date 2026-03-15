<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use Carbon\Carbon;

class EveryDayCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run daily';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_day');
        DB::transaction(function () {
            DB::table('products')
                ->where('is_disabled', 0)
                ->where('updated_at', '<', Carbon::parse('-48 hours'))
                ->update([
                    'approved' => 0, 'is_disabled' => 1,
                    'disabled_at' => now()
                ]);
        }, 5);
        return Command::SUCCESS;
    }
}
