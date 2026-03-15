<?php

namespace App\Http\Controllers\Api\Product;

use App\Http\Controllers\Controller;
use App\Services\Product\ProductSearchService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private const BASE_SEARCH_KEYS = [
        'query',
        'gender',
        'category',
        'brand',
        'price_from',
        'price_to',
    ];

    private ProductSearchService $productSearchService;

    public function __construct(ProductSearchService $productSearchService)
    {
        $this->productSearchService = $productSearchService;
    }

    public function searchProducts(Request $request)
    {
        $validated = $request->validate([
            'search_type' => 'required|in:default,category,latest'
        ]);

        $searchData = $this->extractSearchData($request);

        if (empty($searchData)) {
            return response()->json([]);
        }

        return response()->json($this->productSearchService->search($validated['search_type'], $searchData));
    }

    /**
     * @return array<string, mixed>
     */
    private function extractSearchData(Request $request): array
    {
        $searchKeys = array_merge(self::BASE_SEARCH_KEYS, getFeatures()->pluck('key')->toArray());
        $searchData = [];

        foreach ($request->all() as $key => $value) {
            if (in_array($key, ['query', 'brand'], true)) {
                $searchData[$key] = $value;
                continue;
            }

            if (in_array($key, $searchKeys, true)) {
                $searchData[$key] = is_array($value) ? $value : explode(',', (string)$value);
            }
        }

        return $searchData;
    }
}
