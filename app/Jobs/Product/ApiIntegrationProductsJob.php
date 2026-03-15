<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batch;
use App\Models\Company;

class ApiIntegrationProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 5;

    private $company, $products, $disableProducts, $type;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Company $company, array $products, $type = 'default', array $disableProducts = [])
    {
        $this->company = $company;
        $this->products = $products;
        $this->disableProducts = $disableProducts;
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {

            $jsonData = json_encode($this->products, JSON_THROW_ON_ERROR);

            $path = 'companies/' . $this->company->name . '/';
            $fileName = $this->company->name . '_integration_' . date('Y-m-d H:i:s') . '.json';
            $filePath = $path . $fileName;
            Storage::disk('public')->put($filePath, $jsonData);

            $this->unApproveProducts();
            $this->storeProducts();

        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Api integration error:', ['error' => $message]);
        }
    }

    private function unApproveProducts()
    {
        if ($this->type !== 'stock_quantity') {
            DB::table('products')
                ->whereIn('id', $this->disableProducts)
                ->where('company_id', $this->company->id)
                ->update(['approved' => 0]);
        }
    }

    private function storeProducts()
    {
        $products = collect();

        foreach ($this->products as $product) {
            $products->push(collect($product));
        }

        if ($this->type === 'stock_quantity') {
            $jobs = [new UpdateSpecificFieldsJob($this->company, $products)];
            Bus::batch([$jobs])
                ->catch(function (Batch $batch, $e) {
                    Log::channel('daily')->info('Integration batch error:', ['error' => $e->getMessage()]);
                })->name($this->company->name . ' api stock')
                ->onQueue('update-products-fields')
                ->dispatch();
        } else {
            $jobs = [new StoreProductJob($this->company, $products)];
            Bus::batch($jobs)
                ->catch(function (Batch $batch, $e) {
                    Log::channel('daily')->info('Integration batch error:', ['error' => $e->getMessage()]);
                })->name($this->company->name . ' api')
                ->dispatch();
        }
    }
}
