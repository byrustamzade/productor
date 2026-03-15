<?php

namespace App\QueryFilters\Admin\Product;

class QuantityFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('quantity')) {
            $option = request('quantity');

            if ($option === 'is_zero') {
                $builder->where('quantity', 0);
            }
            if ($option === 'gt_zero') {
                $builder->where('quantity', '>', 0);
            }
        }

        return $builder;
    }
}
