<?php

namespace App\QueryFilters\Api\Product;

class BarcodeFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('barcode')) {
            $builder->where('barcode', request('barcode'));
        }

        return $builder;
    }
}
