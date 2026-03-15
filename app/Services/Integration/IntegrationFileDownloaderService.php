<?php

namespace App\Services\Integration;

use App\Models\Integration;
use App\Traits\Integration\DownloadFilesTrait;
use RuntimeException;

class IntegrationFileDownloaderService
{
    use DownloadFilesTrait;

    /**
     * @return array<string>|string
     */
    public function downloadFile(Integration $integration, string $url, bool $limited = false)
    {
        $integration->loadMissing('company');

        return match ($integration->type) {
            'xml' => $this->downloadXmlFiles($url, $integration),
            'api' => $this->downloadApiFiles($url, $integration, $limited),
            default => throw new RuntimeException('Unsupported integration type: ' . $integration->type),
        };
    }

    /**
     * Download data from the integration URL and persist deduplicated file paths.
     */
    public function downloadAndAttachFile(Integration $integration, string $url): void
    {
        $downloadedFile = $this->downloadFile($integration, $url, true);

        $documents = $this->normalizeDocuments(
            array_merge($integration->files ?? [], is_array($downloadedFile) ? $downloadedFile : [$downloadedFile])
        );

        $integration->documents = json_encode($documents, JSON_THROW_ON_ERROR);
        $integration->is_active = true;
        $integration->save();
    }

    /**
     * @param array<mixed> $files
     * @return array<string>
     */
    private function normalizeDocuments(array $files): array
    {
        $documents = [];

        foreach ($files as $file) {
            if (is_string($file) && $file !== '') {
                $documents[] = $file;
                continue;
            }

            if (is_array($file)) {
                foreach ($file as $item) {
                    if (is_string($item) && $item !== '') {
                        $documents[] = $item;
                    }
                }
            }
        }

        return array_values(array_unique($documents));
    }
}
