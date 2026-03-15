<?php

namespace App\QueryFilters\Admin\Product;

class ParentFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('parent')) {
            $parent = strtolower(request('parent')) === 'yes';

            if ($parent) {
                $builder->whereNull('parent_id');
            } else {
                $builder->whereNotNull('parent_id');
            }

        }

        return $builder;
    }
}
