<?php

namespace App\Services\Integration;

use GuzzleHttp\Client;
use Throwable;

class UrlInspectionService
{
    private const BODY_PREVIEW_LIMIT = 2000;

    /**
     * @return array<string, mixed>
     */
    public function inspect(string $url): array
    {
        $client = new Client(['timeout' => 300, 'connect_timeout' => 300]);

        try {
            $response = $client->request('GET', $url);
            $contentType = $response->getHeaderLine('Content-Type') ?: 'unknown';
            $body = (string)$response->getBody();

            return [
                'error' => false,
                'message' => 'Url returns without any error',
                'content_type' => $contentType,
                'status_code' => $response->getStatusCode(),
                'body' => $this->prepareBodyPreview($body, $contentType),
            ];
        } catch (Throwable $exception) {
            return [
                'error' => true,
                'message' => 'Url returns with error!',
                'error_message' => $exception->getMessage(),
            ];
        }
    }

    private function prepareBodyPreview(string $body, string $contentType): string
    {
        $contentType = strtolower($contentType);

        if (str_contains($contentType, 'xml')) {
            $body = $this->normalizeXmlBody($body);
        } elseif (str_contains($contentType, 'json')) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $encoded = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if (is_string($encoded)) {
                    $body = $encoded;
                }
            }
        }

        return mb_substr($body, 0, self::BODY_PREVIEW_LIMIT) . ' ...';
    }

    private function normalizeXmlBody(string $body): string
    {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($body, null, LIBXML_NOCDATA | LIBXML_PARSEHUGE);
        libxml_clear_errors();

        if ($xml === false) {
            return $body;
        }

        $decoded = json_decode(json_encode($xml), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return $body;
        }

        $encoded = json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return is_string($encoded) ? $encoded : $body;
    }
}
