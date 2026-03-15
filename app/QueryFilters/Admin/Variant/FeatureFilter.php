<?php

namespace App\QueryFilters\Admin\Variant;

class FeatureFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('feature')) {
            $builder->where('feature_id', request('feature'));
        }

        return $builder;
    }
}
