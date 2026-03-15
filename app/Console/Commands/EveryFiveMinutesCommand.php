<?php

namespace App\Console\Commands;

use App\Jobs\Rabbitmq\ReceiveProductsJob;
use App\Jobs\Rabbitmq\SendProductsJob;
use Illuminate\Console\Command;

class EveryFiveMinutesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:five-minutes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'This command will run jobs every fiver minutes.';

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
        ReceiveProductsJob::dispatch();
        return 0;
    }
}
