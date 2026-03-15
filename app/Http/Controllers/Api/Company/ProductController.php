<?php

namespace App\Http\Controllers\Api\Company;

use App\Http\Requests\Api\Company\Product\CreateRequest;
use App\Http\Requests\Api\Company\Product\EditRequest;
use App\QueryFilters\Api\Product\FamilyCodeFilter;
use App\Jobs\Product\ApiIntegrationProductsJob;
use App\QueryFilters\Api\Product\BarcodeFilter;
use App\QueryFilters\Api\Product\BrandFilter;
use App\QueryFilters\Api\Product\CodeFilter;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Pipeline\Pipeline;
use App\Models\Product\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'pages' => 'sometimes|integer',
            'per_page' => 'sometimes|integer|lt:201',
        ]);

        $query = Product::where('company_id', user()->id);

        $products = app(Pipeline::class)->send($query)
            ->through([
                FamilyCodeFilter::class,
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
            if (!empty($data)) {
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

    public function store(CreateRequest $request)
    {
        $validated = $request->validated();
        try {
            $products = $validated['products'];
            $company = user();
            $disableProducts = $validated['available_products'] ?? [];

            ApiIntegrationProductsJob::dispatch($company, $products, "default", $disableProducts);
            $response = [
                'status_code' => 200,
                'status_message' => 'success',
                'message' => "New products will be created and available products will be updated."
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Update specific fields job error:', ['error' => $message]);
            $response = [
                'status_code' => 500,
                'status_message' => 'error',
                'message' => "Something went wrong. We will try to fix issue. Please inform us about this problem."
            ];
            return response()->json($response, 500);
        }
    }

    public function show($product)
    {
        $response = [];
        $product = Product::where('company_id', user()->id)
            ->where(function ($query) use ($product) {
                $query->where('barcode', $product)
                    ->orWhere('id', $product);
            })
            ->with([
                'brand', 'company', 'category', 'images', 'variants.feature', 'gender'
            ])
            ->first();

        if (empty($product)) {
            return response()->json($response, 404);
        }

        $response = [
            'id' => $product->id,
            'code' => $product->code,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'brand' => $product->brand->name ?? null,
            'price' => $product->price,
            'discount_price' => $product->discount_price,
            'quantity' => $product->quantity,
            'short_description' => $product->short_description,
            'long_description' => $product->long_description,
            'category' => $product->category->name,
            'images' => $product->images->pluck('original_url')->toArray(),
        ];

        $variants = [];
        foreach ($product->variants as $variant) {
            $variants[$variant->feature->key] = $variant->name;
        }
        $response = array_merge($response, $variants);

        return response()->json($response);
    }

    public function update(EditRequest $request)
    {
        $validated = $request->validated();
        try {
            $products = $validated['products'];
            $company = user();

            ApiIntegrationProductsJob::dispatch($company, $products, "stock_quantity");
            $response = [
                'status_code' => 200,
                'status_message' => 'success',
                'message' => "Products which exists with given barcodes will be updated."
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Update specific fields job error:', ['error' => $message]);
            $response = [
                'status_code' => 500,
                'status_message' => 'error',
                'message' => "Something went wrong. We will try to fix issue. Please inform us about this problem."
            ];
            return response()->json($response, 500);
        }
    }

    public function destroy($product)
    {
        $response = [];
        $product = Product::where('company_id', user()->id)
            ->where(function ($query) use ($product) {
                $query->where('barcode', $product)
                    ->orWhere('id', $product);
            })
            ->first();

        if (empty($product)) {
            return response()->json($response, 404);
        }

        try {
            DB::beginTransaction();

            $response = [
                'status_code' => 200,
                'status_message' => 'success',
                'message' => "Product with barcode '$product->barcode' deleted successfully"
            ];

            $product->delete();

            DB::commit();
            return response()->json($response);
        } catch (\Exception $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine();
            Log::channel('daily')->info('Update specific fields job error:', ['error' => $message]);

            $response = [
                'status_code' => 500,
                'status_message' => 'error',
                'message' => "Something went wrong. We will try to fix issue. Please inform us about this problem."
            ];
            return response()->json($response, 500);
        }
    }
}
