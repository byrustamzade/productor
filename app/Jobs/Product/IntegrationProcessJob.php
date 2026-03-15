<?php

namespace App\Jobs\Product;

use App\Services\Integration\IntegrationDataService;
use App\Services\Integration\IntegrationFileDownloaderService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batchable;
use App\Models\Integration;
use Illuminate\Bus\Batch;

class IntegrationProcessJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3590;
    public $tries = 1;

    private $integrator, $jobs, $files, $type;
    private IntegrationDataService $integrationDataService;
    private IntegrationFileDownloaderService $integrationFileDownloaderService;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Integration $integration = null, $type = 'default')
    {
        $this->integrator = $integration;
        $this->jobs = [];
        $this->files = [];
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(
        IntegrationDataService $integrationDataService,
        IntegrationFileDownloaderService $integrationFileDownloaderService
    )
    {
        $this->integrationDataService = $integrationDataService;
        $this->integrationFileDownloaderService = $integrationFileDownloaderService;

        try {
            Log::channel('daily')->info('Process integration start:', ['info' => 'done']);

            $this->processIntegration($this->integrator);

            Log::channel('daily')->info('Process integration end:', ['info' => 'done']);

            echo "Integration downloads end" . PHP_EOL;
            $files = $this->files;
            $integration = $this->integrator;

            if ($integration) {
                $batchName = $integration->company->description;
            } else {
                $batchName = "All companies";
            }
            Log::channel('daily')->info('Total jobs:', ['info' => count($this->jobs)]);

            if (!empty($this->jobs) && $this->type === 'stock_quantity') {
                echo "Batch start, total jobs: " . count($this->jobs) . PHP_EOL;
                $queueName = 'update-products-fields';
                Bus::batch($this->jobs)->then(function (Batch $batch) use ($files, $integration) {
                    UpdateParentJob::dispatch($integration->company);
                    IntegrationLastProcessJob::dispatch($files, $integration)
                        ->onQueue('approve-products');
                })->catch(function (Batch $batch, $e) use ($integration) {
                    IntegrationFailedJob::dispatch($integration);
                })->finally(function () use ($integration) {
                    ApproveProductsJob::dispatch($integration)->onQueue('approve-products');
                })->name($batchName . ' stock')
                    ->onQueue($queueName)
                    ->dispatch();
                $info = "Batch end, total jobs: " . count($this->jobs);
                Log::channel('daily')->info($info, ['info' => 'done']);
            } else {
                echo "Batch start, total jobs: " . count($this->jobs) . PHP_EOL;
                Bus::batch($this->jobs)->then(function (Batch $batch) use ($files, $integration) {
                    UpdateParentJob::dispatch($integration->company);
                    IntegrationLastProcessJob::dispatch($files, $integration)
                        ->onQueue('approve-products');
                })->catch(function (Batch $batch, $e) use ($integration) {
                    IntegrationFailedJob::dispatch($integration);
                })->finally(function () use ($integration) {
                    ApproveProductsJob::dispatch($integration)->onQueue('approve-products');
                })->name($batchName)
                    ->onQueue('store-product')
                    ->dispatch();
            }
            $info = "Batch end, total jobs: " . count($this->jobs);
            echo $info . PHP_EOL;
            Log::channel('daily')->info($info, ['info' => 'done']);
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Integrate products job error:', ['error' => $message]);
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Integrate products job error:', ['error' => $message]);
        }

        echo "Job end " . PHP_EOL;
        Log::channel('daily')->info('Integration job end', ['info' => 'done']);
    }

    /**
     * @throws \Throwable
     */
    private function processIntegration($integration)
    {
        Log::channel('daily')->info('Process integration file download start:', ['info' => 'done']);
        $files = $this->downloadFiles($integration);

        Log::channel('daily')->info('Process integration file download end:', ['info' => 'done']);

        foreach ($files as $index => $file) {
            if ($integration->type === 'xml') {
                $data = $this->integrationDataService->parseXmlFile($file);
                $this->files[$integration->company->name][] = $file;
            } else {
                $data = $this->integrationDataService->parseJsonFile($file);
                $this->files[$integration->company->name][] = $file;
            }

            Log::channel('daily')->info('Process integration data process start for file ' . $index . ' start:', ['info' => 'done']);
            $storeData = null;
            try {
                $products = $this->integrationDataService->extractArrayData($data);
                $storeData = $this->integrationDataService->mapProducts($integration, $products);
                $totalData = $storeData->count();
                echo 'File: ' . $index . ' products: ' . $totalData . PHP_EOL;
            } catch (\Exception $e) {
                $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
                Log::channel('daily')->info('Integrate process error:', ['error' => $message]);
            }
            Log::channel('daily')->info('Process integration data process start for file ' . $index . ' end:', ['info' => 'done']);

            if ($storeData) {
                foreach ($storeData->chunk(1000) as $products) {
                    if ($this->type === 'stock_quantity') {
                        $this->jobs[] = [new UpdateSpecificFieldsJob($integration, $products)];
                    } else {
                        $this->jobs[] = [new StoreProductJob($integration, $products)];
                    }
                }
            }
        }

        $integration->documents = json_encode([]);
        $integration->save();
    }

    private function downloadFiles($integration)
    {
        $urls = $integration->urls;
        $integration->documents = json_encode([]);
        $integration->save();

        try {
            $files = $integration->files ?? [];
            $arrayFiles = [];

            foreach ($urls as $url) {
                $file = $this->integrationFileDownloaderService->downloadFile($integration, $url);
                if (!is_array($file)) {
                    $files[] = $file;
                } else {
                    $arrayFiles[] = $file;
                }
            }
            if (!empty($arrayFiles)) {
                $files = array_merge($files, ...$arrayFiles);
            }
            $files = array_unique($files);

            $integration->documents = array_values($files);
        } catch (\Exception $e) {
            $integration->createLog("Loading data from given urls throws error.");
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Integrate load from url error:', ['error' => $message]);

            return [];
        }

        return $integration->files;
    }
}
