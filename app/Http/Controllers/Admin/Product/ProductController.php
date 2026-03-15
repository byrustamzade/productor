<?php

namespace App\Http\Controllers\Admin\Product;

use App\QueryFilters\Admin\Product\DisabledFilter;
use App\QueryFilters\Admin\Product\QuantityFilter;
use App\QueryFilters\Admin\Product\ApproveFilter;
use App\QueryFilters\Admin\Product\CompanyFilter;
use App\QueryFilters\Admin\Product\ParentFilter;
use App\QueryFilters\Admin\Product\BrandFilter;
use App\QueryFilters\Admin\Product\QueryFilter;
use App\Jobs\Rabbitmq\SendProductsJob;
use App\Http\Controllers\Controller;
use Illuminate\Pipeline\Pipeline;
use App\Models\Product\Product;
use Illuminate\Http\Request;
use App\Models\Partner;
use App\Models\Company;
use App\Models\Brand;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'page' => 'sometimes',
            'per_page' => 'sometimes'
        ]);

        if (empty($request->all())) {
            $products = collect();
        } else {
            $query = Product::query();

            $products = app(Pipeline::class)->send($query)
                ->through([
                    QueryFilter::class,
                    ApproveFilter::class,
                    CompanyFilter::class,
                    BrandFilter::class,
                    ParentFilter::class,
                    QuantityFilter::class,
                    DisabledFilter::class
                ])->thenReturn()
                ->with([
                    'company', 'partner', 'brand', 'images',
                    'variants', 'familyProducts', 'partner'
                ])
                ->paginate($validated['per_page'] ?? 50);
            $products->setPath('');
            $products->appends($request->all());
        }

        $companies = Company::where('is_active', 1)->select('id as value', 'description as label')->get();
        $brands = Brand::where('is_active', 1)->select('id as value', 'description as label', 'company_id')->get();

        return Inertia::render('admin/Product/Browse', [
            'products' => $products,
            'companies' => $companies,
            'brands' => $brands
        ]);
    }

    public function create(Request $request)
    {
        $partners = Partner::where('is_active', 1)->get();

        return Inertia::render('admin/Product/Add', [
            'partners' => $partners
        ]);
    }

    public function store(Request $request)
    {
        //
    }

    /**
     * @throws \JsonException
     */
    public function show(Product $product)
    {
        $product->load([
            'partner', 'company', 'brand', 'category', 'variants.feature', 'gender',
            'childProducts.variants.feature',
            'childProducts.images' => function ($query) {
                $query->orderBy('main', 'desc');
            },
            'parentProduct.images' => function ($query) {
                $query->orderBy('main', 'desc');
            },
            'images' => function ($query) {
                $query->orderBy('main', 'desc');
            },
            'familyProducts.images' => function ($query) {
                $query->orderBy('main', 'desc');
            }
        ]);

        $imageExists = !$product->images->isEmpty();
        $mainImage = $product->images->first();
        $mainImageInS3 = $mainImage ? $mainImage->s3_url : '';
        $cExists = $product && $product->category;
        $categoryExists = $cExists && !empty($product->category->display_name) && !empty($product->category->slugged_display_name);
        $priceGreat = $product->price > 0;
        $isDisabled = $product->is_disabled;

        $approveProblem = '<ul style="list-style: none; line-height: 12px; padding:0;">';

        if ($imageExists) {
            $approveProblem .= "<li class='text-success'>Image exists: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-warning'>Image exists: NO</li><br>";
        }
        if ($categoryExists) {
            $approveProblem .= "<li class='text-success'>Category exists: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-warning'>Category exists: NO</li><br>";
        }
        if ($priceGreat) {
            $approveProblem .= "<li class='text-success'>Price greater than 0: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-warning'>Price greater than 0: NO</li><br>";
        }
        if ($mainImage) {
            $approveProblem .= "<li class='text-success'>Main image exists: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-warning'>Main image exists: NO</li><br>";
        }
        if ($mainImageInS3) {
            $approveProblem .= "<li class='text-success'>Main image uploaded to aws: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-warning'>Main image uploaded to aws: NO</li><br>";
        }
        if ($isDisabled) {
            $approveProblem .= "<li class='text-warning'>Is disabled from vendor: YES</li><br>";
        } else {
            $approveProblem .= "<li class='text-success'>Is disabled from vendor: NO</li><br>";
        }

        $approveProblem .= "</ul>";

        return Inertia::render('admin/Product/Show', [
            'product' => $product,
            'approve_problem' => $approveProblem
        ]);
    }

    public function sendProductToPartner(Product $product)
    {
        SendProductsJob::dispatch(null, [$product->id]);

        return redirect()->route('products.show', $product)->with([
            'success' => 'Product send successfully'
        ]);
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
