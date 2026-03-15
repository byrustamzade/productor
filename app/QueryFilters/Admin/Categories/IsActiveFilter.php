<?php

namespace App\QueryFilters\Admin\Categories;

class IsActiveFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('is_active')) {
            $isActive = strtolower(request('is_active')) === 'yes';
            $builder->where('is_active', $isActive);
        }

        return $builder;
    }
}
