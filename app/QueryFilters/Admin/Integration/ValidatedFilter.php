<?php

namespace App\QueryFilters\Admin\Integration;

class ValidatedFilter
{
    /**
     * Execute query builder.
     *
     * @return builder
     */
    public function handle($request, $next)
    {
        $builder = $next($request);

        if (request()->filled('validated')) {
            $validated = strtolower(request('validated')) === 'yes';
            $builder->where('validated', $validated);
        }

        return $builder;
    }
}
