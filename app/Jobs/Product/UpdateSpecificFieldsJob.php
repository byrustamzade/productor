<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Product\Product;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use App\Helpers\BatchUpdate;
use App\Models\Integration;

class UpdateSpecificFieldsJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $integration, $products, $company, $partner, $error;

    public $timeout = 3600;
    public $tries = 5;

    private $fields = [
        'quantity', 'price', 'discount_price'
    ];

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($integration, $products)
    {
        $this->onQueue('update-products-fields');
        $this->company = $integration instanceof Integration ? $integration->company : $integration;
        $this->partner = $this->company->partner;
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
            DB::transaction(function () {
                $this->updateSpecificFields();
            }, 5);

        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file: ' . $e->getFile();
            Log::channel('daily')->info('Update specific fields job error:', ['error' => $message]);
            if ($this->attempts() > 4) {
                $this->fail($e);
            } else {
                $this->release(10);
            }
        }
    }

    private function updateSpecificFields()
    {
        $productBarcodes = $this->products->pluck('barcode');
        $productsExists = Product::where('partner_id', $this->partner->id)
            ->where('company_id', $this->company->id)
            ->whereIn('barcode', array_filter($productBarcodes->toArray()))
            ->select('barcode', 'id', 'update_hash')
            ->get()
            ->keyBy('barcode');

        $updateProducts = [];

        foreach ($this->products as $product) {
            $barcodeCheck = !is_array($product['barcode']) && !empty($product['barcode']);

            if ($barcodeCheck && !empty($productsExists->get($product['barcode']))) {
                $dbProduct = $productsExists->get($product['barcode']);
                $updateHash = md5(serialize($product));

                if ($updateHash !== $dbProduct->update_hash) {

                    $price = $product['price'] && $this->company->price_point_problem ?
                        (float)pricePointClear($product['price']) : (float)$product['price'];

                    $price = round($price * $this->company->margin, 2);
                    $price = $this->company->margin > 1 ? priceRounder($price) : $price;
                    $price += $price > 0 ? $this->company->extra_charge : 0;


                    if ($product['discount_price']) {
                        $discountPrice = $this->company->price_point_problem ?
                            (float)pricePointClear($product['discount_price']) : (float)$product['discount_price'];
                    } else {
                        $discountPrice = 0;
                    }

                    $discountPrice = round($discountPrice * $this->company->margin, 2);
                    $discountPrice = $this->company->margin > 1 ? priceRounder($discountPrice) : $discountPrice;
                    $discountPrice += $discountPrice > 0 ? $this->company->extra_charge : 0;

                    $updateProducts[] = [
                        'id' => $dbProduct->id,
                        'price' => $price,
                        'discount_price' => $discountPrice,
                        'quantity' => max((int)$product['quantity'], 0),
                        'update_hash' => $updateHash,
                        'updated_at' => now(),
                        'send_to_partner' => 1,
                        'is_disabled' => 0,
                        'disabled_at' => null
                    ];
                } else {
                    $updateProducts[] = [
                        'id' => $dbProduct->id,
                        'is_disabled' => 0,
                        'send_to_partner' => 0,
                        'disabled_at' => null
                    ];
                }
            }
        }

        if (!empty($updateProducts)) {
            $batchUpdate = new BatchUpdate();
            $batchUpdate->update(new Product, $updateProducts, 'id');
        }
    }

    public function tags()
    {
        return ['product:update-specific-fields'];
    }
}
