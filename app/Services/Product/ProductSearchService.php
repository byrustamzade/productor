<?php

namespace App\Services\Product;

use App\Traits\Elasticsearch\GeneralTrait;

class ProductSearchService
{
    use GeneralTrait;

    /**
     * @param array<mixed> $searchData
     * @return object
     */
    public function search(string $searchType, array $searchData)
    {
        return $this->getProducts($searchType, $searchData);
    }
}
