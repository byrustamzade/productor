<?php

namespace App\Http\Controllers\Api\Product;

use App\QueryFilters\Api\Product\FamilyCodeFilter;
use App\QueryFilters\Api\Product\BarcodeFilter;
use App\QueryFilters\Api\Product\CompanyFilter;
use App\QueryFilters\Api\Product\BrandFilter;
use App\QueryFilters\Api\Product\CodeFilter;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use App\Models\Product\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function getProducts(Request $request)
    {
        $validated = $request->validate([
            'pages' => 'sometimes|integer',
            'per_page' => 'sometimes|integer|lt:201',
        ]);

        $query = Product::where('partner_id', user()->id);

        $products = app(Pipeline::class)->send($query)
            ->through([
                FamilyCodeFilter::class,
                CompanyFilter::class,
                BrandFilter::class,
                CodeFilter::class,
                BarcodeFilter::class,
            ])->thenReturn()
            ->with([
                'brand', 'company', 'category', 'images', 'variants.feature', 'gender'
            ])
            ->paginate($validated['per_page'] ?? 50);

        $response = [];
        foreach ($products as $product) {
            $data = getSingleProductReponse($product);
            if(!empty($data)){
                $response['items'][] = $data;
            }
        }
        if (!array_key_exists('items', $response)) {
            $response['items'] = [];
        }
        $response['current_page'] = $products->currentPage();
        $response['last_page'] = $products->lastPage();
        $response['per_page'] = $products->perPage();

        return response()->json($response);
    }


    public function getProductBySlug($slug)
    {
        $response = [];
        $product = Product::where('partner_id', user()->id)
            ->where(function ($query) use ($slug) {
                $query->where('slug', $slug)
                    ->orWhere('id', $slug);
            })
            ->with([
                'brand', 'company', 'category', 'images', 'variants.feature', 'gender',
                'childProducts.variants.feature', 'parentProduct.variants.feature',
                'familyProducts.variants.feature', 'familyProducts.images'
            ])
            ->first();

        if (empty($product)) {
            return response()->json($response, 404);
        }

        $response = getParentProductResponse($product);
        return response()->json($response);
    }

    public function getProductsById(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required'
        ]);

        $ids = explode(',', $validated['id']);

        $products = Product::where('partner_id', user()->id)
            ->whereIn('id', $ids)
            ->with([
                'brand', 'company', 'category', 'images', 'variants.feature', 'gender'
            ])
            ->get()
            ->keyBy('id');

        $response = [];
        foreach ($ids as $id) {
            $product = $products->get($id);
            if ($product) {
                $response[$id] = getSingleProductReponse($product);
            } else {
                $response[$id] = [];
            }
        }
        return response()->json($response);
    }
}
