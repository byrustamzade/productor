<?php

namespace App\Jobs\Rabbitmq;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use App\Jobs\Product\DisableSendToPartnerJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use PhpAmqpLib\Message\AMQPMessage;
use Illuminate\Support\Facades\Log;
use App\Models\Product\Product;
use Illuminate\Bus\Queueable;

class SendProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 1;

    private $company, $products;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($company = null, $products = [])
    {
        $this->company = $company;
        $this->products = $products;

    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (config('settings.rabbitmq.active')) {
            $this->prepareProducts();
        }
    }

    private function prepareProducts()
    {
        $products = Product::query();

        if ($this->company) {
            $products = $products->where('company_id', $this->company->id);
        }

        if (!empty($this->products)) {
            $products = $products->whereIn('id', $this->products);
        }
        if (!$this->company && empty($this->products)) {
            $products = $products->where('send_to_partner', 1);
        }

        $products->with([
            'brand', 'company', 'category', 'images', 'variants.feature', 'gender'
        ])
            ->chunk(5000, function ($products) {
                $data = [];
                foreach ($products as $product) {
                    $response = getSingleProductReponse($product);
                    if (!empty($response)) {
                        $data[] = $response;
                    }
                }

                if ($products->count() !== 0 && count($data) === 0) {
                    $ids = $products->pluck('id')->toArray();
                    DisableSendToPartnerJob::dispatch($ids);
                }

                if (!empty($data)) {
                    ProcessSendProductsJob::dispatch($data);
                }
            });
    }
}
