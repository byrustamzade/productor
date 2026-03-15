<?php

namespace App\Traits\Elasticsearch;

trait PriceFilterSearchTrait
{
    public function getPriceFilterSearchData()
    {
        $filters = $this->prepareFiltersForElastic();

        $searchData["bool"]["should"][] = [
            "match_all" => (object)[]
        ];

        if (!empty($filters)) {
            $searchData["bool"]["filter"] = $filters;
        }

        return $searchData;
    }
}
