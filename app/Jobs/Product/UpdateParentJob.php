<?php

namespace App\Jobs\Product;

use App\Models\Company;
use App\Services\Product\ParentProductService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;

class UpdateParentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private Company $company;
    public $timeout = 1800;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Company $company)
    {
        $this->company = $company;
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(ParentProductService $parentProductService)
    {
        try {
            $parentProductService->updateParents($this->company);
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Update parent job error:', ['error' => $message]);
            if ($this->attempts() > 3) {
                $this->fail($e);
            }
        }
    }

    public function tags()
    {
        return ['product:update-parent'];
    }
}
