<?php

namespace App\QueryFilters\Admin\Product;

class DisabledFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('disabled')) {
            $approved = strtolower(request('disabled')) === 'yes';
            $builder->where('is_disabled', $approved);
        }

        return $builder;
    }
}
