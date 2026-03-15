<?php

namespace App\Http\Controllers\Admin;

use App\Traits\Integration\ProcessTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Inertia\Inertia;

class UrlCheckerController extends Controller
{
    use ProcessTrait;

    public function index(Request $request)
    {
        return Inertia::render('admin/UrlChecker/Browse');
    }

    public function checkUrl(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required'
        ]);

        $client = new Client(['timeout' => 300, 'connect_timeout' => 300]);
        try {
            $response = $client->request('GET', $validated['url']);

            $headers = $response->getHeaders();
            $contentType = array_key_exists('Content-Type', $headers) ? $headers['Content-Type'][0] : 'unknown';

            if (strpos($contentType, 'xml') !== false) {
                $content = $this->getArrayData($response->getBody()->getContents());
                $content = json_encode($content, JSON_THROW_ON_ERROR);
            } else if (strpos($contentType, 'json') !== false) {
                $content = $response->getBody()->getContents();
            } else {
                $content = "Unknown content. Its not xml or json";
            }

            $data = collect([
                'error' => false,
                'message' => 'Url returns without any error',
                'content_type' => $contentType,
                'status_code' => $response->getStatusCode(),
                'body' => substr($content, 0, 2000) . ' ...'
            ]);

        } catch (\Exception $exception) {
            $data = collect([
                'error' => true,
                'message' => 'Url returns with error!',
                'error_message' => $exception->getMessage(),
            ]);
        }

        return Inertia::render('admin/UrlChecker/Browse', ['response' => $data]);
    }
}
