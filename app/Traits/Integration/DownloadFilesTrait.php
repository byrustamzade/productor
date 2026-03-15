<?php

namespace App\Traits\Integration;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Request;
use App\Models\Integration;
use GuzzleHttp\Client;
use GuzzleHttp\Pool;

trait DownloadFilesTrait
{
    private $jsonData = [];
    private $totalProducts = 0;

    private function downloadXmlFiles($url, Integration $integration)
    {
        $name = pathinfo($url, PATHINFO_FILENAME);

        if (strpos($name, '.xml') === false) {
            $name .= '.xml';
        }

        $opts = [
            "https" => [
                "user_agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/98.0.4758.102 Safari/537.36",
                "HTTP_USER_AGENT" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/98.0.4758.102 Safari/537.36",
                "timeout" => 300
            ],
            "http" => [
                "user_agent" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/98.0.4758.102 Safari/537.36",
                "HTTP_USER_AGENT" => "Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/98.0.4758.102 Safari/537.36",
                "timeout" => 300
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ]
        ];

        $context = stream_context_create($opts);
        $contents = file_get_contents($url, false, $context);
        $path = 'companies/' . $integration->company->name . '/xml/';
        $filePath = $path . $name;
        Storage::disk('public')->put($filePath, $contents);

        return $filePath;
    }

    /**
     * @throws \Exception
     * @throws \GuzzleHttp\Exception\GuzzleException
     */
    private function downloadApiFiles($url, Integration $integration, $limited = false)
    {
        $this->jsonData = [];
        $this->totalProducts = 0;

        if ($integration->login_type === 'basic') {

            $options = json_decode($integration->options, true);
            $token = base64_encode($integration->username . ':' . base64_decode($integration->password));
            $requestData = [
                'query' => $options,
                'headers' => [
                    'Authorization' => 'Basic ' . $token
                ],
                'connect_timeout' => 20,
                'timeout' => 20
            ];

            $client = new Client(['base_uri' => $url, 'timeout' => 20, 'connect_timeout' => 20]);

            [$lastPage, $products] = $this->getApiLastPage($client, $requestData, $integration, false);

            if ($limited) {
                $jsonData = $products;
            } else {
                $this->guzzleMultiPageDataGet($client, $url, $requestData, 1, $lastPage);
                echo 'After bulk get' . PHP_EOL;

                $jsonData = $this->jsonData;
            }

            $jsonData = !empty($jsonData) ? array_merge(...$jsonData) : [];
            $files = [];
            Log::channel('daily')->info('Total products:', ['total' => count($jsonData)]);
            Log::channel('daily')->info('Total products on counter:', ['total' => $this->totalProducts]);

            foreach (array_chunk($jsonData, 5000) as $index => $data) {
                Log::channel('daily')->info('Stored files:', ['file_index' => $index]);
                try {
                    $fileData = json_encode($data);

                    $path = 'companies/' . $integration->company->name . '/';
                    $fileName = $integration->company->name . '_integration_' . $index . '.json';
                    $filePath = $path . $fileName;
                    Storage::disk('public')->put($filePath, $fileData);
                    $files[] = $filePath;
                } catch (\Exception $e) {
                    $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
                    Log::channel('daily')->info('Store file error:', ['error' => $message]);
                }
            }

            return $files;
        }
        return [];
    }


    /**
     * @throws \JsonException
     */
    private function getApiLastPage($client, $requestData, $integration, $nonCache = true)
    {
        $page = 1;

        $loadMore = true;
        $totalPages = 0;
        $products = [];

        if ($nonCache || !Cache::store('redis')->get($integration->company_id . '_last_page')) {
            while ($loadMore) {
                $requestData['query']['page'] = $page;

                $response = $client->get(
                    '',
                    $requestData
                );

                $productData = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);

                if ($response->getStatusCode() === 200) {
                    if (empty($productData)) {
                        $totalPages = $page;
                        $loadMore = false;
                    } else {
                        $products[] = $productData;
                    }
                }

                $page += 200;
            }

            Cache::store('redis')->put($integration->company_id . '_last_page', $totalPages, 86400);
        } else {
            $totalPages = Cache::store('redis')->get($integration->company_id . '_last_page');
        }

        return [$totalPages, $products];
    }

    /**
     * @throws \JsonException
     */
    private function guzzleMultiPageDataGet($client, $baseUrl, $requestData, $start, $end)
    {
        echo "start function" . PHP_EOL;
        $requests = function () use ($baseUrl, $requestData, $start, $end) {
            for ($i = $start; $i <= $end; $i++) {
                $requestData['query']['page'] = $i;
                $url = $baseUrl . '?' . http_build_query($requestData['query']);
                yield new Request('GET', $url, $requestData['headers']);
            }
        };

        echo "start pool" . PHP_EOL;
//        Log::channel('daily')->info('Download files:', ['info' => 'start pool']);
        $pool = new Pool($client, $requests(), [
            'concurrency' => 50,
            'options' => ['timeout' => 15, 'connect_timeout' => 5],
            'fulfilled' => function (Response $response, $index) {
                // this is delivered each successful response
                $productData = json_decode($response->getBody(), true, 512, JSON_THROW_ON_ERROR);
                echo 'Index: ' . $index . PHP_EOL;
                Log::channel('daily')->info('Download files:', ['index' => $index]);

                if (!empty($productData) && $response->getStatusCode() === 200) {
                    $this->jsonData[] = $productData;
                    $this->totalProducts += count($productData);
                }
            },
            'rejected' => function (\Exception $reason) {
                // this is delivered each failed request
                $message = 'Error: ' . $reason->getMessage();
                echo $message;
                Log::channel('daily')->info('Integrate load from url exception:', ['error' => $message]);
            },
        ]);

        // Initiate the transfers and create a promise
        $promise = $pool->promise();

        // Force the pool of requests to complete.
        $promise->wait(false);

        echo "end function" . PHP_EOL;
//        Log::channel('daily')->info('Download files:', ['info' => 'end pool']);
    }
}
