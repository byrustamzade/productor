<?php

namespace App\Services\Integration;

use App\Models\Integration;
use App\Traits\Integration\ProcessTrait;
use Illuminate\Support\Collection;

class IntegrationDataService
{
    use ProcessTrait;

    /**
     * @return array<mixed>
     */
    public function parseXmlFile(string $filePath): array
    {
        $data = $this->xmlToArray($filePath);

        return is_array($data) ? $data : [];
    }

    /**
     * @return array<mixed>
     */
    public function parseJsonFile(string $filePath): array
    {
        $data = $this->jsonToArray($filePath);

        return is_array($data) ? $data : [];
    }

    /**
     * @param mixed $data
     * @return mixed
     */
    public function extractArrayData($data)
    {
        return $this->getArrayData($data);
    }

    /**
     * @param mixed $products
     */
    public function mapProducts(Integration $integration, $products): Collection
    {
        return $this->getData($integration, is_array($products) ? $products : []);
    }
}
