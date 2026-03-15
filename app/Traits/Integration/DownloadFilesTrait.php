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
        if ($integration->login_type === 'basic') {

            $options = json_decode($integration->options, true);
            $token = base64_encode($integration->username . ':' . base64_decode($integration->password));
            $requestData = [
                'query' => $options,
                'curl_headers' => [
                    'Accept: application/json',
                    'Authorization: Basic ' . $token
                ],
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

    //Old usage
    private function bulkGetData($baseUrl, $requestData, $start, $end)
    {
        try {
            $urls = [];

            for ($i = $start; $i <= $end; $i++) {
                $requestData['query']['page'] = $i;
                $urls[] = $baseUrl . '?' . http_build_query($requestData['query']);
            }

            $multiCurl = array();

            // multi handle
            $mh = curl_multi_init();
            set_time_limit(1000);

            foreach ($urls as $i => $url) {
                // URL from which data will be fetched
                $multiCurl[$i] = curl_init();
                curl_setopt($multiCurl[$i], CURLOPT_URL, $url);
                curl_setopt($multiCurl[$i], CURLOPT_HEADER, 0);
                curl_setopt($multiCurl[$i], CURLOPT_HTTPHEADER, $requestData['curl_headers']);
                curl_setopt($multiCurl[$i], CURLOPT_RETURNTRANSFER, true);
                curl_setopt($multiCurl[$i], CURLOPT_TIMEOUT, 3);
                curl_setopt($multiCurl[$i], CURLOPT_AUTOREFERER, true);
                curl_setopt($multiCurl[$i], CURLOPT_FAILONERROR, true);
                curl_setopt($multiCurl[$i], CURLOPT_FOLLOWLOCATION, true);
                curl_setopt($multiCurl[$i], CURLOPT_CONNECTTIMEOUT_MS, 3000);
                curl_multi_add_handle($mh, $multiCurl[$i]);
            }
            curl_multi_setopt($mh, CURLMOPT_MAXCONNECTS, 5);

            $active = null;
            do {
                $mrc = curl_multi_exec($mh, $active);
            } while ($mrc === CURLM_CALL_MULTI_PERFORM);

            while ($active && $mrc === CURLM_OK) {
                // Wait for activity on any curl-connection
                if (curl_multi_select($mh) === -1) {
                    usleep(1);
                }

                // Continue to exec until curl is ready to
                // give us more data
                do {
                    $mrc = curl_multi_exec($mh, $active);
                } while ($mrc === CURLM_CALL_MULTI_PERFORM);
            }

            echo 'After execution.' . PHP_EOL;
            // get content and remove handles
            foreach ($multiCurl as $key => $ch) {
                $result = curl_multi_getcontent($ch);
                $data = json_decode($result, true);
                if (!empty($data)) {
                    $this->jsonData[] = $data;
                    $this->totalProducts += count($data);
                }
                curl_multi_remove_handle($mh, $ch);
            }
            // close
            curl_multi_close($mh);
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            Log::channel('daily')->info('Integrate load from url exception:', ['error' => $message]);
        }
    }
}
