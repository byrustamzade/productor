<?php

namespace App\Traits\Product;

use Illuminate\Support\Facades\DB;
use App\Models\Product\Product;
use App\Models\Company;
use Illuminate\Support\Facades\Log;

trait ParentProductsTrait
{
    private function updateParents(Company $company)
    {
        $this->updateProductsParent($company);
    }

    private function updateProductsParent(Company $company)
    {
        //SET PRODUCT PARENT
        $familyItems = Product::where('company_id', $company->id)
            ->selectRaw('family_code, MIN(id) as id')
            ->groupBy('family_code')
            ->get();

        foreach ($familyItems as $index => $family) {

            $message = 'Total parent family code: ' . $index;
            Log::channel('daily')->info('Update parent job:', ['message' => $message]);

            DB::table('products')
                ->where('family_code', $family->family_code)
                ->where('id', '!=', $family->id)
                ->update(['parent_id' => $family->id]);
        }
    }
}
