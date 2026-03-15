<?php

namespace App\Traits\Elasticsearch;

use App\QueryFilters\Api\Product\Elasticsearch\PriceFilter;
use App\Models\Product\Product;

trait GeneralTrait
{
    use AggregationTrait, DefaultSearchTrait, CategorySearchTrait, LatestSearchTrait, BestSellerSearchTrait;

    private function getProducts(string $searchType, array $searchData)
    {
        $response = [];

        try {
            $filters = $this->prepareFiltersForElastic($searchData);

            if ($searchType === 'default') {
                $elasticData = $this->getDefaultSearchData($searchData['query'] ?? null, $filters);
                $products = $this->getElasticProducts($elasticData);
                $content = $this->prepareDataForResponse($products);
            } elseif ($searchType === 'category') {
                $elasticData = $this->getCategorySearchData($searchData['category'] ?? null, $filters);
                $products = $this->getElasticProducts($elasticData);
                $content = $this->prepareDataForResponse($products);
            } elseif ($searchType === 'latest') {
                //Latest
                $elasticData = $this->getLatestSearchData($filters);
                $products = $this->getElasticProducts($elasticData, 500, ['field' => 'id', 'direction' => 'desc']);
                $content = $this->prepareDataForResponse($products);
            } elseif ($searchType === 'bestseller') {
                //Bestseller
            }

            if (!empty($content)) {
                if (array_key_exists('filters', $content)) {
                    $response['filters'] = [];
                    foreach ($content['filters'] as $key => $filter) {
                        $response['filters'][] = $this->getBuckets($filter, $key);
                    }
                }
                if (array_key_exists('items', $content)) {
                    $response['products'] = $content['items'];
                }
            }
        } catch (\Exception $exception) {
            //Error while getting data from elastic
            dd($exception);
        }

        return response()->json($response, 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)->getData();
    }

    private function getElasticProducts(array $elasticData, $size = null, $order = [])
    {
        $products = Product::searchQuery($elasticData)
            ->trackTotalHits(true);
        $products = $this->prepareAggregates($products, $elasticData);
        if ($size) {
            $products = $products->size($size);
        }

        if (!empty($order)) {
            if (array_key_exists('field', $order)) {
                $direction = array_key_exists('direction', $order) ? $order['direction'] : 'asc';
                $products = $products->sort($order['field'], $direction);
            } else {
                $products = $products->sort('position');
            }
        } else {
            $products = $products->sort('position');
        }

        $sortData = $this->prepareSort();
        if (!empty($sortData)) {
            $products = $products->sortRaw($sortData);
        }

        $products = $products->load([
            'images',
            'gender',
            'brand',
            'variants.feature',
            'category'
        ]);

        return $products;
    }

    private function prepareFiltersForElastic(array $searchData)
    {
        $filters = [];

        if (array_key_exists('brand', $searchData) && !empty($searchData['brand'])) {
            $filters[]["terms"]['brand.keyword'] = $searchData['brand'];
        }

        if (array_key_exists('category', $searchData) && !empty($searchData['category'])) {
            $filters[]["terms"]['category_slugs.keyword'] = $searchData['category'];
        }

        if (array_key_exists('gender', $searchData) && !empty($searchData['gender'])) {
            $filters[]["terms"]['gender.keyword'] = $searchData['gender'];
        }

        if (!is_null(PriceFilter::getFilter())) {
            $filters[]["range"][PriceFilter::getKeyWord()] = PriceFilter::getFilter();
        }

        $features = getFeatures();

        foreach ($features as $feature) {
            if (array_key_exists($feature->key, $searchData)) {
                $filters[]["terms"][$feature->key . '.keyword'] = $searchData[$feature->key];
            }
        }

        return $filters;
    }

    private function prepareSort()
    {
        $allowedFields = ['price'];
        $allowedDirections = ['asc', 'desc'];
        $sortData = explode('_', request()->query('sort'));
        $field = isset($sortData[0]) && in_array($sortData[0], $allowedFields, true) ? $sortData[0] : null;
        $direction = $field && isset($sortData[1]) && in_array($sortData[1], $allowedDirections, true) ? $sortData[1] : null;

        return $field && $direction ? [$field => ['order' => $direction]] : [];
    }

    private function prepareDataForResponse($items)
    {
        $products = $items->paginate(24);
        $filters = $items->execute()->aggregations();
        $productsArr = collect();
        $total = $products->total();
        foreach ($products as $product) {
            $product->model() ? $productsArr->push($product->model()) : $total--;
        }

        $productsArr !== null && !$productsArr->isEmpty() ? $products->setCollection($productsArr) : $products->setCollection(collect());

        foreach ($products as $product) {
            $this->prepareProductDataForResponse($product);
        }
        return ['items' => $products, 'filters' => $filters, 'total' => $total];
    }

    private function prepareProductDataForResponse($product)
    {
        $images = [];

        foreach ($product->images as $image) {
            $images[] = [
                'url' => !empty($image->s3_url) ? $image->s3_url : $image->original_url,
                'main_image' => optional($image->pivot)->main === 1
            ];
        }

        $product->makeHidden(['images']);
        $product->image = $images;

        $product->brand->makeHidden(['id', 'company_id', 'is_active', 'created_at', 'updated_at', 'deleted_at']);
        $product->variants->makeHidden([
            'id', 'feature_id', 'name', 'slug', 'position', 'is_active', 'created_at', 'updated_at', 'deleted_at',
            'laravel_through_key', 'feature'
        ]);

        $product->features = $product->variants->groupBy('feature.key');
        $product->categories = explode(' >> ', $product->category->display_name);
        $product->category_slugs = explode(' >> ', $product->category->slugged_display_name);

        $product->gender->makeHidden([
            'id', 'name', 'slug', 'is_active', 'created_at', 'updated_at',
            'laravel_through_key'
        ]);

        $product->makeHidden([
            'created_at', 'deleted_at', 'partner_id', 'company_id',
            'brand_id', 'parent_id', 'updated_at', 'variants', 'category'
        ]);

    }
}
