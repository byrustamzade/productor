<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Bus\Queueable;
use App\Models\Integration;
use Illuminate\Bus\Batch;
use App\Models\Partner;
use App\Models\Company;
use App\Models\Brand;

class ApproveProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 5;

    private $integration, $brands, $companies, $partners, $jobs;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Integration $integration = null)
    {
        if (optional($integration)->type) {
            $this->onQueue('approve-products-' . optional($integration)->type);
        } else {
            $this->onQueue('approve-products');
        }
        $this->integration = $integration;
        $this->jobs = [];
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            DB::beginTransaction();

            if (!empty($this->integration)) {
                $company = $this->integration->company;
                $batchName = $company->description . ' Approve';
                if ($company->is_active) {
                    $brands = Brand::where('company_id', $company->id)->get();
                    $productsQuery = DB::table('products')
                        ->whereIn('brand_id', $brands->pluck('id')->toArray())
                        ->where('company_id', $company->id);
                } else {
                    $productsQuery = null;
                }
                $this->integration->last_updated_at = now();
                $this->integration->save();
            } else {
                $batchName = 'Approve Batch';
                $brands = Brand::where('is_active', 1)->get();
                $companies = Company::where('is_active', 1)->get();
                $partners = Partner::where('is_active', 1)->get();

                $productsQuery = DB::table('products')
                    ->whereIn('brand_id', $brands->pluck('id')->toArray())
                    ->whereIn('company_id', $companies->pluck('id')->toArray())
                    ->whereIn('partner_id', $partners->pluck('id')->toArray());
            }

            DB::commit();
            if ($productsQuery) {
                $productsQuery->select('id')->orderBy('id')->chunk(1000, function ($products) {
                    $this->jobs[] = new ApproveProcessorJob($products, $this->integration);
                });
                if (optional($this->integration)->type) {
                    $queueName = 'approve-products-' . optional($this->integration)->type;
                } else {
                    $queueName = 'approve-products';
                }
                Bus::batch($this->jobs)->catch(function (Batch $batch, $e) {
                    Log::channel('daily')->info('Approve products error:', ['error' => $e->getMessage()]);
                })->name($batchName)
                    ->onQueue($queueName)
                    ->dispatch();
            }
        } catch (\Exception $e) {
            DB::rollback();
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Approve products job error:', ['error' => $message]);
            if ($this->attempts() > 4) {
                $this->fail($message);
            } else {
                throw $e;
            }
        }
    }

    public function tags()
    {
        return ['product:approve'];
    }
}
