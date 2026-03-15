<?php

namespace App\QueryFilters\Admin\Product;

class ApproveFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('approved')) {
            $approved = strtolower(request('approved')) === 'yes';
            $builder->where('approved', $approved);
        }

        return $builder;
    }
}
