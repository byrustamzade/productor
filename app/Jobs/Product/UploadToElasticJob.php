<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;
use App\Models\Integration;

class UploadToElasticJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $integration;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Integration $integration = null)
    {
        $this->integration = $integration;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if ($this->integration) {
            Artisan::call('scout:import', [
                'model' => 'App\\Models\\Product\\Product'
            ]);
        }
    }

    public function tags()
    {
        return ['product:upload-to-elastic'];
    }
}
