<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Product\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batchable;
use App\Models\Integration;

class ApproveProcessorJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $integration, $products;

    public $timeout = 3600;
    public $tries = 5;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($products, Integration $integration = null)
    {
        if (optional($integration)->type) {
            $this->onQueue('approve-products-' . optional($integration)->type);
        } else {
            $this->onQueue('approve-products');
        }
        $this->integration = $integration;
        $this->products = $products;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            //SENDING DATA FROM THERE TO PARTNER IS WRONG!!!!
            $products = Product::whereIn('id', $this->products->pluck('id')->toArray())
                ->with([
                    'partner', 'company', 'brand', 'images' => function ($query) {
                        $query->where('main', 1);
                    },
                    'variants.feature', 'childProducts',
                    'parentProduct', 'category'
                ])
                ->get();
            $approve = [];
            $unApprove = [];

            foreach ($products as $product) {
                $imageExists = !$product->images->isEmpty();
                $mainImage = $product->images->first();
                $mainImageExists = $mainImage && $mainImage->s3_url;
                $cExists = $product && $product->category;
                $categoryExists = $cExists && $product->category->is_active && !empty($product->category->display_name) && !empty($product->category->slugged_display_name);
                $priceGreat = $product->price > 0;
                $isDisabled = $product->is_disabled;

                if (!$imageExists || !$categoryExists || !$priceGreat || !$mainImageExists || $isDisabled) {
                    $unApprove[] = $product->id;
                } else {
                    $approve[] = $product->id;
                }
            }
            $this->approve($approve, $unApprove, $products);
        } catch (\Exception $e) {
            Log::channel('daily')->info('Approve products process error:', ['error' => $e->getMessage()]);
            if ($this->attempts() > 5) {
                $this->fail($e);
            } else {
                $this->release();
            }
        }
    }

    private function approve($approve, $unApprove, $products)
    {
        DB::transaction(function () use ($approve, $unApprove) {
            DB::table('products')->whereIn('id', $approve)->update(['approved' => 1]);
            DB::table('products')->whereIn('id', $unApprove)->update(['approved' => 0]);
        });
    }

    public function tags()
    {
        return ['product:approve-processor'];
    }
}
