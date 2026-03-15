<?php

namespace App\Jobs\Image;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use App\Models\Company;

class StoreImageJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $company, $images, $products;
    private $uniqueId;

    public $timeout = 3600;
    public $tries = 5;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Company $company, Collection $products)
    {
        $this->products = $products;
        $this->company = $company;
        $this->onQueue('store-image');
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try {
            $images = array_values(
                array_unique(
                    array_merge(...$this->products->pluck('images')->toArray())
                )
            );
            $this->images = DB::table('images')->whereIn('original_url', $images)
                ->where('company_id', $this->company->id)
                ->select('id', 'original_url')
                ->get()
                ->keyBy('original_url');
            $this->uniqueId = uniqid('', false);

            DB::transaction(function () {
                [$bulkProductImages, $bulkInsertDelete] = $this->prepareBulkData();
                $this->insertBulkData($bulkProductImages, $bulkInsertDelete);
            }, 5);
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Store images to db job error:', ['error' => $message]);
            if ($this->attempts() > 4) {
                $this->fail($e);
            } else {
                $this->release(random_int(3, 30));
            }
        }
    }

    private function prepareBulkData()
    {
        $bulkInsertProductImages = [];
        $bulkInsertDelete = [];
        $checkInArray = [];

        foreach ($this->products as $product) {
            $productImages = $product['images'];
            $mainImage = true;
            foreach ($productImages as $productImage) {
                $productId = $product['id'] ?? null;
                if (!is_array($productImage)) {
                    $image = $this->images->get($productImage);
                    if ($image) {
                        if ($productId && $image && (!array_key_exists($productId, $checkInArray)
                                || !in_array($image->id, $checkInArray[$productId], true))) {
                            $bulkInsertDelete[] = $productId;
                            $bulkInsertProductImages[] = [
                                'product_id' => $productId,
                                'main' => $mainImage === true ? 1 : 0,
                                'image_id' => $image->id
                            ];
                            $mainImage = false;
                            $checkInArray[$productId][] = $image->id;
                        }
                    }
                }
            }
        }

        return [$bulkInsertProductImages, $bulkInsertDelete];
    }

    private function insertBulkData(array $bulkInsertProductImages, array $deleteIds)
    {
        DB::table('product_images')->whereIn('product_id', $deleteIds)->delete();
        DB::table('product_images')->insert(array_unique($bulkInsertProductImages, SORT_REGULAR));
    }

    public function tags()
    {
        return ['image:store'];
    }
}
