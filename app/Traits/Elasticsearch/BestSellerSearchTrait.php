<?php

namespace App\Traits\Elasticsearch;

use Brendfoni\Order\Models\ShippingProduct;
use Illuminate\Support\Facades\DB;

trait BestSellerSearchTrait
{
    public function getBestSellerSearchtData()
    {
        $filters = $this->prepareFiltersForElastic();

        $searchData["bool"]["filter"]["terms"] = [
            'id' => $this->getBestSellerIds()
        ];

        if (!empty($filters)) {
            $searchData["bool"]["filter"] = $filters;
        }
        return $searchData;
    }

    private function getBestSellerIds()
    {
        $bestSellerIds = ShippingProduct::with([
            'product.parentProduct' => function ($query) {
                return $query->forCustomer();
            }
        ])
            ->select(['product_id', DB::raw('count(product_id) as total')])
            ->whereHas('product')
            ->groupBy('product_id')
            ->orderBy('total', 'desc')
            ->get()
            ->map(function ($orderProduct) {
                return $orderProduct->product = $orderProduct->product->parentProduct ?? $orderProduct->product;
            })
            ->unique()
            ->pluck('id');
        return $bestSellerIds->filter(function ($value) {
            return !is_null($value);
        });
    }
}
