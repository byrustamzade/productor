<?php

namespace App\Jobs\Rabbitmq;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use App\Jobs\Product\DisableSendToPartnerJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use PhpAmqpLib\Message\AMQPMessage;
use Illuminate\Bus\Queueable;

class ProcessSendProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $tries = 1;

    private $items;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($items)
    {
        $this->items = $items;
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \JsonException
     */
    public function handle()
    {
        $this->sendProductsToRabbit($this->items);
    }

    /**
     * @throws \JsonException
     */
    private function sendProductsToRabbit($products): void
    {
        try {
            $host = config('settings.rabbitmq.host');
            $port = config('settings.rabbitmq.port');
            $user = config('settings.rabbitmq.user');
            $password = config('settings.rabbitmq.password');
            $queue = config('settings.rabbitmq.send_queue');
            $exchange = config('settings.rabbitmq.exchange');
            $route = config('settings.rabbitmq.route');

            $connection = new AMQPStreamConnection($host, $port, $user, $password);
            $channel = $connection->channel();

            $channel->queue_declare($queue, false, true, false, false);

            foreach (array_chunk($products, 1000) as $chunkedProducts) {
                $updateSend = [];
                foreach ($chunkedProducts as $product) {
                    $msg = new AMQPMessage(json_encode($product, JSON_THROW_ON_ERROR));
                    $channel->basic_publish($msg, $exchange, $route);
                    $updateSend[] = $product['id'];
                }
                DisableSendToPartnerJob::dispatch($updateSend);
            }

            $channel->close();
            $connection->close();
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Send products to rabbit job error:', ['error' => $message]);
            if ($this->attempts() > 7) {
                $this->fail($e);
            } else {
                $this->release(random_int(3, 60));
            }
        }
    }
}
