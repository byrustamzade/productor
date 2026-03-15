<?php

namespace App\Console\Commands;

use App\Jobs\Product\IntegrateProductsJob;
use App\Jobs\Image\UploadImagesToAwsJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;

class EveryHourCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:hour';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs for every hour.';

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
        IntegrateProductsJob::dispatch(null, 'stock_quantity', 'every_hour');
        UploadImagesToAwsJob::dispatch();

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        DB::table('telescope_entries_tags')->truncate();
        DB::table('telescope_entries')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        return 0;
    }
}
