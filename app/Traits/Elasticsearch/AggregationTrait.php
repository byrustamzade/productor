<?php

namespace App\Traits\Elasticsearch;

use Illuminate\Support\Arr;
use Illuminate\Support\Str;

trait AggregationTrait
{
    private $query, $searchData;

    private function prepareAggregates($query, $searchData)
    {
        $this->query = $query;
        $this->searchData = $searchData;

        $this->prepareBrandAggregate();
        $this->prepareOptionsAggregate();
        $this->prepareCategoriesAggregate();
        $this->prepareGendersAggregate();
        return $this->query;
    }

    private function getBuckets($filters, $field)
    {
        $filtersArray = $filters->raw();
        if (array_key_exists('buckets', $filtersArray)) {
            $result[$field] = Arr::pluck($filtersArray['buckets'], 'key');
        } else if (array_key_exists('aggregate', $filtersArray)) {
            $result[$field] = Arr::pluck($filtersArray['aggregate'][$field]['buckets'], 'key');
        } else {
            $result[$field] = [];
        }

        return array_unique($result, SORT_REGULAR);
    }

    private function prepareBrandAggregate()
    {
        $filters = $this->getGlobalFilter('brand.keyword', "brands");
        $this->query->aggregate("brands", $filters);
    }

    private function prepareOptionsAggregate()
    {
        $features = getFeatures();
        foreach ($features as $feature) {
            $filters = $this->getGlobalFilter($feature->key . '.keyword', Str::plural($feature->key));
            $this->query->aggregate(Str::plural($feature->key), $filters);
        }
    }

    private function prepareCategoriesAggregate()
    {
        $filters = $this->getGlobalFilter('category_slugs.keyword', "categories");
        $this->query->aggregate("categories", $filters);
    }

    private function prepareGendersAggregate()
    {
        $filters = $this->getGlobalFilter('genders.keyword', "genders");
        $this->query->aggregate("genders", $filters);
    }

    private function getGlobalFilter($field, $aggName)
    {
        $defaultData = [
            "terms" => [
                "field" => $field,
                "size" => 50
            ]
        ];

        $arr = [
            "global" => (object)[],
            "aggs" => [
                "aggregate" => [
                    "filter" => [
                        "bool" => []
                    ],
                    "aggs" => [
                        $aggName => [
                            "terms" => [
                                "field" => $field,
                                "size" => 15
                            ]
                        ]
                    ],

                ]
            ]
        ];

        if (!array_key_exists('bool', $this->searchData)) {
            return $defaultData;
        }

        if (!array_key_exists('filter', $this->searchData['bool'])) {
            return $defaultData;
        }

        $filters = $this->searchData['bool']['filter'];

        foreach ($filters as $key => $items) {
            if (multiDimensionalArraySearch($items, $field)) {
                unset($filters[$key]);
            }
        }

        $filters = array_merge($filters);

        if (array_key_exists('should', $this->searchData['bool'])) {
            $shouldTerms = $this->searchData['bool']['should'];

            foreach ($shouldTerms as $key => $items) {
                if (multiDimensionalArraySearch($items, $field)) {
                    unset($shouldTerms[$key]);
                }
            }

            if (empty($shouldTerms)) {
                $boolData = [
                    "filter" => $filters
                ];
            } else {
                $boolData = [
                    "should" => $this->searchData['bool']['should'],
                    "minimum_should_match" => 1,
                    "filter" => $filters
                ];
            }
        } else {
            $boolData = [
                "filter" => $filters
            ];
        }

        $arr["aggs"]["aggregate"]["filter"]["bool"] = $boolData;

        return $arr;
    }
}
