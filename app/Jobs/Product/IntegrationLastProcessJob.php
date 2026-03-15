<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Bus\Queueable;
use App\Models\Integration;
use Carbon\Carbon;

class IntegrationLastProcessJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 5;

    private $integration, $files;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($files, Integration $integration = null)
    {
        $this->integration = $integration;
        $this->files = $files;
        $this->onQueue('approve-products');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $uploadToAws = config('settings.upload_to_aws');

        if ($this->integration) {
            DB::table('products')
                ->where('company_id', $this->integration->company->id)
                ->where('is_disabled', 1)
                ->whereBetween('disabled_at', [Carbon::parse('-48 hours'), Carbon::parse('-24 hours')])
                ->update(['send_to_partner' => 1]);
        }

        //Upload images and integration files to aws s3 if allowed
        if ($uploadToAws) {
            UploadIntegrationFilesToAwsJob::dispatch($this->files)->onQueue('approve-products');
        }
    }
}
