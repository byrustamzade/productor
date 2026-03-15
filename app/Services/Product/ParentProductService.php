<?php

namespace App\Services\Product;

use App\Models\Company;
use App\Models\Product\Product;
use Illuminate\Support\Facades\DB;

class ParentProductService
{
    public function updateParents(Company $company): void
    {
        Product::where('company_id', $company->id)
            ->where('is_disabled', 0)
            ->selectRaw('family_code, MIN(id) as id')
            ->groupBy('family_code')
            ->orderByRaw('MIN(id)')
            ->chunk(1000, function ($familyItems) {
                $parentProductIds = $familyItems->pluck('id')->toArray();

                if (!empty($parentProductIds)) {
                    DB::transaction(function () use ($parentProductIds) {
                        DB::table('products')
                            ->whereIn('id', $parentProductIds)
                            ->update(['parent_id' => null]);
                    }, 5);
                }

                foreach ($familyItems as $family) {
                    DB::transaction(function () use ($family) {
                        DB::table('products')
                            ->where('family_code', $family->family_code)
                            ->where('id', '!=', $family->id)
                            ->update(['parent_id' => $family->id]);
                    }, 5);
                }
            });
    }
}
