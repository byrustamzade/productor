<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use App\Models\Integration;

class IntegrateProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 1;

    private $updateTime, $integrator, $type;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Integration $integration = null, $type = 'default', $updateTime = null)
    {
        $this->integrator = $integration;
        $this->type = $type;
        $this->updateTime = $updateTime;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            if ($this->integrator) {
                //Call only one integration
                IntegrationProcessJob::dispatch($this->integrator, $this->type);
            } else {
                //Call all validated integrations
                $integrations = Integration::with('company.brands')
                    ->where('validated', 1)
                    ->where('is_active', 1);

                if ($this->updateTime) {
                    $integrations = $integrations->where('stock_update_time', $this->updateTime);
                }

                $integrations->chunk(10, function ($items) {
                    foreach ($items as $integration) {
                        IntegrationProcessJob::dispatch($integration, $this->type);
                    }
                    sleep(20);
                });
            }

        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Integrate products job error:', ['error' => $message]);
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Integrate products job error:', ['error' => $message]);
        }

        echo "Job end " . PHP_EOL;
    }

    public function tags()
    {
        return ['product:integrate'];
    }
}
