<?php

namespace App\Jobs\Rabbitmq;

use PhpAmqpLib\Connection\AMQPStreamConnection;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Bus\Queueable;

class ReceiveProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if (config('settings.rabbitmq.active')) {
            try {
                $host = config('settings.rabbitmq.host');
                $port = config('settings.rabbitmq.port');
                $user = config('settings.rabbitmq.user');
                $password = config('settings.rabbitmq.password');
                $queue = config('settings.rabbitmq.receive_queue');

                $connection = new AMQPStreamConnection($host, $port, $user, $password);
                $channel = $connection->channel();

                $channel->queue_declare($queue, false, true, false, false);

                $result = true;
                while ($result !== null) {
                    $result = $channel->basic_get($queue, true);
                    if ($result) {
                        $productData = json_decode($result->body, true, 512, JSON_THROW_ON_ERROR);
                        if (array_key_exists('status_code', $productData) && $productData['status_code'] !== 200) {
                            $this->data[] = $productData['id'];
                        }
                    }
                }

                $channel->close();
                $connection->close();

                if (!empty($this->data)) {
                    DB::table('products')->whereIn('id', $this->data)->update(['send_to_partner' => 1]);
                    SendProductsJob::dispatch();
                }

            } catch (\Exception $e) {
                $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
                Log::channel('daily')->info('Receive products from rabbit job error:', ['error' => $message]);
                if ($this->attempts() > 7) {
                    $this->fail($e);
                } else {
                    $this->release(random_int(3, 60));
                }
            }
        }
    }
}
