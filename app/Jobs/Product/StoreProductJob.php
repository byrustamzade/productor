<?php

namespace App\Jobs\Product;

use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Jobs\Image\StoreImageJob;
use App\Models\IntegrationField;
use App\Models\Product\Product;
use App\Models\CompanyCategory;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use App\Models\Integration;
use App\Models\Category;
use App\Models\Variant;
use App\Models\Feature;
use App\Models\Gender;
use App\Models\Brand;

class StoreProductJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $retryAfter = 15;
    public $tries = 7;

    private $integration, $company, $partner, $products, $fields;
    private $features, $variants, $genders, $bulkInserts;
    private $updateData;

    public function __construct($integration, Collection $products)
    {
        ini_set('memory_limit', '-1');
        $this->company = $integration instanceof Integration ? $integration->company : $integration;
        $this->partner = $this->company->partner;
        $this->products = $products;
        $integrationFields = IntegrationField::where('is_active', true)->get();
        $features = Feature::all()->keyBy('key');
        $this->fields = $integrationFields;
        $this->features = $features;
        $this->integration = $integration;
        $this->updateData = collect();
        $this->onQueue('store-product');
    }

    /**
     * @throws \Throwable
     */
    public function handle()
    {
        try {
            DB::transaction(function () {
                $this->storeCategories();
                $this->storeVariants();
                $this->storeBrands();
                $this->storeGenders();
                $this->storeProduct();
                if (!$this->updateData->isEmpty() && $this->batch()) {
                    $this->batch()->add([
                        new UpdateProductJob($this->integration, $this->products)
                    ]);
                }
            }, 5);

            echo "done";
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Store products job error:', ['error' => $message]);
            if ($this->attempts() > 7) {
                $this->fail($e);
            }
        }
    }

    private function storeVariants()
    {
        $options = $this->fields->where('type', 'option');
        $variants = [];
        foreach ($options as $option) {
            $data = $this->products->pluck($option->key)
                ->toArray();
            $filteredData = array_filter($data, function ($e) {
                return !is_array($e);
            });
            $filteredData = array_filter($filteredData);
            $filteredData = array_values(array_unique($filteredData));
            $variantData = [];
            foreach ($filteredData as $variant) {
                $variantData[slugify($variant)] = $variant;
            }

            $variants[$option->key] = $variantData;
        }

        foreach ($variants as $key => $values) {
            $feature = $this->features->get($key);
            if ($feature) {
                $existData = Variant::where('feature_id', $feature->id)
                    ->whereIn('slug', array_keys($values))
                    ->get()
                    ->pluck('slug')
                    ->toArray();

                $insertData = [];
                foreach ($values as $slugKey => $value) {
                    if (!in_array($slugKey, $existData, true)) {
                        $insertData[] = [
                            'feature_id' => $feature->id,
                            'name' => $value,
                            'slug' => $slugKey,
                            'is_active' => 1,
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                    }
                }

                if (!empty($insertData)) {
                    DB::table('variants')->insertOrIgnore($insertData);
                }
                $storedVariants = Variant::where('feature_id', $feature->id)
                    ->whereIn('slug', array_keys($values))
                    ->get()
                    ->keyBy('slug');
                $this->variants[$key] = $storedVariants;
            }
        }
    }

    public function storeBrands()
    {
        $productBrands = $this->products->pluck('brand')->toArray();
        $filteredData = array_filter($productBrands, function ($e) {
            return !is_array($e);
        });
        $filteredData = array_filter($filteredData);
        $filteredBrands = [];
        $filteredBrandSlugs = [];
        foreach ($filteredData as $data) {
            $brand = slugify($data);
            if (!empty($brand)) {
                if (!in_array($brand, $filteredBrandSlugs, true)) {
                    $filteredBrands[$brand] = $data;
                    $filteredBrandSlugs[] = $brand;
                }
            }
        }

        if (!empty($filteredBrands)) {
            $existData = Brand::where('company_id', $this->company->id)
                ->whereIn('name', $filteredBrandSlugs)
                ->get()
                ->pluck('name')
                ->toArray();

            $insertData = [];
            foreach ($filteredBrands as $key => $filteredBrand) {
                if (!in_array($key, $existData, true)) {
                    $insertData[] = [
                        'company_id' => $this->company->id,
                        'name' => $key,
                        'description' => $filteredBrand,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
            }
            if (!empty($insertData)) {
                Brand::insertOrIgnore($insertData);
            }
        }
        $this->brands = Brand::where('company_id', $this->company->id)
            ->get()->keyBy('name');
    }

    public function storeGenders()
    {
        $productGenders = $this->products->pluck('gender')->toArray();
        $filteredData = array_filter($productGenders, function ($e) {
            return !is_array($e);
        });
        $filteredData = array_filter($filteredData);
        $filteredGenders = [];
        foreach ($filteredData as $data) {
            if (!is_array($data) && !array_key_exists(slugify($data), $filteredGenders)) {
                $filteredGenders[slugify($data)] = $data;
            }
        }

        if (!empty($filteredGenders)) {
            $existData = Gender::whereIn('slug', array_keys($filteredGenders))
                ->get()
                ->pluck('slug')
                ->toArray();

            $insertData = [];
            foreach ($filteredGenders as $key => $filteredGender) {
                if (!in_array($key, $existData, true)) {
                    $insertData[] = [
                        'name' => $filteredGender,
                        'slug' => $key,
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
            }
            if (!empty($insertData)) {
                Gender::insertOrIgnore($insertData);
            }
        }
        $this->genders = Gender::all()->keyBy('slug');
    }

    public function storeCategories()
    {
        $productCategories = $this->products->pluck('categories')->toArray();
        $productCategories = array_filter($productCategories, function ($e) {
            return !is_array($e) || !empty($e);
        });
        $productCategories = array_values(array_unique($productCategories));

        if (!empty($productCategories)) {

            foreach ($productCategories as $index => $category) {
                $productCategories[$index] = slugify($category);
            }

            $existData = Category::whereIn('slug', $productCategories)
                ->get()
                ->pluck('slug')
                ->toArray();

            $insertData = [];
            $insertCompanyCategoriesData = [];
            foreach ($productCategories as $productCategory) {
                if (!in_array($productCategory, $existData, true)) {
                    $insertData[] = [
                        'name' => $productCategory,
                        'slug' => slugify($productCategory),
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                $insertCompanyCategoriesData[] = [
                    'name' => $productCategory,
                    'slug' => slugify($productCategory),
                    'company_id' => $this->company->id,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            if (!empty($insertData)) {
                Category::insertOrIgnore($insertData);
            }
            if (!empty($insertCompanyCategoriesData)) {
                CompanyCategory::insertOrIgnore($insertCompanyCategoriesData);
            }

            $this->categories = Category::whereIn('slug', $productCategories)
                ->get()
                ->keyBy('slug');
        }
    }

    /**
     * @throws \Exception
     */
    public function storeProduct()
    {
        if (!empty($this->brands) && !$this->brands->isEmpty()) {
            //Storing products
            $productBarcodes = $this->products->pluck('barcode');
            $productsExists = Product::where('partner_id', $this->partner->id)
                ->where('company_id', $this->company->id)
                ->whereIn('barcode', array_filter($productBarcodes->toArray()))
                ->select('barcode', 'id', 'update_hash')
                ->with('category', 'variants')
                ->get()
                ->keyBy('barcode');

            $this->bulkInserts['products'] = [];
            $this->bulkInserts['product_barcodes'] = [];
            $this->bulkInserts['product_family_codes'] = collect();

            $startIndex = null;
            $endIndex = null;
            if ($this->integration instanceof Integration && array_key_exists('family_code_index', $this->integration->parameters)) {
                $familyCodeIndex = explode('-', $this->integration->parameters['family_code_index']);
                if (count($familyCodeIndex) > 0) {
                    $startIndex = array_key_exists(0, $familyCodeIndex) ? (int)$familyCodeIndex[0] : null;
                    $endIndex = array_key_exists(1, $familyCodeIndex) ? (int)$familyCodeIndex[1] : null;
                }
            }

            foreach ($this->products as $productKey => $product) {
                $barcodeCheck = !is_array($product['barcode']) && !empty($product['barcode']);
                $productFamilyCodeCheck = !empty($product['code']) && !is_array($product['code']);
                $nameCheck = !empty($product['name']) && !is_array($product['name']);
                $sDescriptionCheck = !is_array($product['short_description']);
                $lDescriptionCheck = !is_array($product['long_description']);
                $updateHash = md5(serialize($product));

                if ($barcodeCheck && $productFamilyCodeCheck && $nameCheck && $sDescriptionCheck && $lDescriptionCheck) {
                    $this->prepareInsertImages($product);
                    $brand = $this->brands->get(slugify($product['brand']));
                    if (empty($brand)) {
                        $brand = $this->brands->first();
                    }

                    if (empty($productsExists->get($product['barcode']))) {
                        //Store data
                        if (!in_array($product['barcode'], $this->bulkInserts['product_barcodes'], true)) {
                            $colorFamily = $product['color'] ? slugify($product['color']) : null;
                            $code = substr($product['code'], $startIndex ?? 0, $endIndex ?? strlen($product['code']));
                            $productFamilyCode = slugify($this->company->name . '_' . $colorFamily . '_' . $code);
                            $code = slugify($this->company->name . '_' . $code);

                            $price = $product['price'] && $this->company->price_point_problem ?
                                (float)pricePointClear($product['price']) : (float)$product['price'];

                            $price = round($price * $this->company->margin, 2);
                            $price = $this->company->margin > 1 ? priceRounder($price) : $price;
                            $price += $price > 0 ? $this->company->extra_charge : 0;


                            if ($product['discount_price']) {
                                $discountPrice = $this->company->price_point_problem ?
                                    (float)pricePointClear($product['discount_price']) : (float)$product['discount_price'];
                            } else {
                                $discountPrice = 0;
                            }
                            $discountPrice = round($discountPrice * $this->company->margin, 2);
                            $discountPrice = $this->company->margin > 1 ? priceRounder($discountPrice) : $discountPrice;
                            $discountPrice += $discountPrice > 0 ? $this->company->extra_charge : 0;

                            $extraFields = $this->fields->where('type', 'extra');

                            $extraData = [];
                            foreach ($extraFields as $extraField) {
                                if ($product->has($extraField->key)) {
                                    $extraData[$extraField->key] = $product[$extraField->key];
                                }
                            }

                            $this->bulkInserts['products'][] = [
                                'partner_id' => $this->partner->id,
                                'company_id' => $this->company->id,
                                'brand_id' => $brand->id,
                                'barcode' => $product['barcode'],
                                'code' => $code,
                                'family_code' => $productFamilyCode,
                                'name' => $product['name'],
                                'slug' => slugify($product['name'] . '_' . $product['barcode']),
                                'discount_price' => $discountPrice,
                                'price' => $price,
                                'quantity' => max((int)$product['quantity'], 0),
                                'short_description' => $product['short_description'],
                                'long_description' => $product['long_description'],
                                'position' => random_int(1, 2147483640),
                                'parent_id' => null,
                                'approved' => 0,
                                'is_disabled' => 0,
                                'extra' => json_encode($extraData, JSON_THROW_ON_ERROR),
                                'created_at' => now(),
                                'updated_at' => now(),
                                'update_hash' => $updateHash
                            ];
                            $this->bulkInserts['product_barcodes'][] = $product['barcode'];
                            $familyCodeData = collect();
                            $familyCodeData->put('barcode', $product['barcode']);
                            $familyCodeData->put('family_code', $productFamilyCode);
                            $familyCodeData->put('brand', $brand->id);
                            $familyCodeData->put('default_gender', $brand->default_gender);
                            $this->bulkInserts['product_family_codes']->push($familyCodeData);
                        }
                    } else {
                        //Update data
                        $brand = $this->brands->get(slugify($product['brand']));
                        if (empty($brand)) {
                            $brand = $this->brands->first();
                        }

                        $colorFamily = $product['color'] ? slugify($product['color']) : null;
                        $code = substr($product['code'], $startIndex ?? 0, $endIndex ?? strlen($product['code']));
                        $productFamilyCode = slugify($this->company->name . '_' . $colorFamily . '_' . $code);
                        $code = slugify($this->company->name . '_' . $code);

                        $product['code'] = $code;
                        $product->put('family_code', $productFamilyCode);
                        $product->put('brand', $brand->id);
                        $product->put('default_gender', $brand->default_gender);
                        $product->put('id', $productsExists->get($product['barcode'])->id);
                        $product->put('old_update_hash', $productsExists->get($product['barcode'])->update_hash);
                        $productCategory = $productsExists->get($product['barcode'])->category;
                        if ($productCategory) {
                            $categoryHashed = $updateHash . $productCategory->display_name . $productCategory->slugged_display_name;
                        } else {
                            $categoryHashed = $updateHash;
                        }
                        $categoryHashed .= serialize($productsExists->get($product['barcode'])->variants->toArray());
                        $product->put('new_update_hash', md5($categoryHashed));

                        $this->updateData->push($product);
                    }
                } else {
                    $this->products->forget($productKey);
                }
            }
            if (count($this->bulkInserts['products']) > 0) {
                Product::insert($this->bulkInserts['products']);
                $this->insertedData = Product::where('partner_id', $this->partner->id)
                    ->where('company_id', $this->company->id)
                    ->whereIn('barcode', $this->bulkInserts['product_barcodes'])
                    ->select('barcode', 'id', 'family_code')
                    ->get();
            }
            $this->prepareInserts();
        } else {
            throw new \Exception('Brand for company ' . $this->company->description . ' not found. Please add one.');
        }
    }

    private function prepareInserts()
    {
        if (!empty($this->insertedData) && !$this->insertedData->isEmpty()) {

            $products = $this->products->keyBy('barcode');
            $familyProducts = $this->bulkInserts['product_family_codes']->keyBy('barcode');

            foreach ($this->insertedData as $storedProduct) {
                $product = $products->get($storedProduct->barcode);
                $familyProduct = $familyProducts->get($storedProduct->barcode);
                $category = !is_array($product['categories']) ? $this->categories->get(slugify($product['categories'])) : null;
                $products->get($storedProduct->barcode)->put('id', $storedProduct->id);

                if (!empty($this->genders)) {
                    if (!empty($product['gender'])) {
                        $productGender = slugify($product['gender']);
                        $gender = $this->genders->get($productGender);
                        if ($gender) {
                            $this->bulkInserts['genders'][] = [
                                'product_id' => $storedProduct->id,
                                'gender_id' => $gender->id
                            ];
                        }
                    } else {
                        $gender = $familyProduct['default_gender'] ?? null;
                        if (!empty($gender)) {
                            $this->bulkInserts['genders'][] = [
                                'product_id' => $storedProduct->id,
                                'gender_id' => $gender
                            ];
                        }
                    }
                }

                if (!empty($this->variants)) {
                    foreach ($this->features as $key => $feature) {
                        $variants = $this->variants[$key] ?? null;
                        $productVariant = $product[$key] ?? null;
                        $productVariant = slugify($productVariant);
                        if (!empty($variants)) {
                            $productVariant = $variants->get($productVariant);
                            if ($productVariant) {
                                $this->bulkInserts['variants'][] = [
                                    'product_id' => $storedProduct->id,
                                    'variant_id' => $productVariant->id
                                ];
                            }
                        }
                    }
                }

                if (!empty($familyProduct) && !$familyProduct->isEmpty()) {
                    $this->bulkInserts['family_products'][] = [
                        'company_id' => $this->company->id,
                        'brand_id' => $familyProduct['brand'],
                        'product_id' => $storedProduct->id,
                        'name' => $familyProduct['family_code'],
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }

                if (!empty($this->categories) && !empty($category)) {
                    $this->bulkInserts['categories'][] = [
                        'product_id' => $storedProduct->id,
                        'category_id' => $category->id
                    ];
                }
            }
        }
        $this->storeBulkInserts();
    }

    private function prepareInsertImages($product)
    {
        if (!empty($product['images'])) {
            $storableImages = [];
            foreach ($product['images'] as $image) {
                if (!empty($image)) {
                    if (!in_array($image, $storableImages, true)) {
                        $this->bulkInserts['images'][] = $image;
                        $storableImages[] = $image;
                    }
                }
            }
        }
    }

    private function storeBulkInserts()
    {
        ini_set('memory_limit', '-1');
        if (array_key_exists('variants', $this->bulkInserts)) {
            DB::table('product_variants')->insertOrIgnore($this->bulkInserts['variants']);
        }
        if (array_key_exists('categories', $this->bulkInserts)) {
            DB::table('product_categories')
                ->insertOrIgnore($this->bulkInserts['categories']);
        }
        if (array_key_exists('genders', $this->bulkInserts)) {
            DB::table('product_genders')->insertOrIgnore($this->bulkInserts['genders']);
        }

        $this->storeImages();

        if (array_key_exists('family_products', $this->bulkInserts)) {
            DB::table('product_families')->insertOrIgnore($this->bulkInserts['family_products']);
        }
    }

    private function storeImages()
    {
        if (array_key_exists('images', $this->bulkInserts) && !empty($this->bulkInserts['images'])) {
            $imagesData = DB::table('images')->whereIn('original_url', $this->bulkInserts['images'])->get();
            $existImages = $imagesData->pluck('original_url')->toArray();
            $result = array_diff($this->bulkInserts['images'], $existImages);

            $insertData = [];
            foreach ($result as $image) {
                $insertData[] = [
                    'company_id' => $this->company->id,
                    'original_url' => $image,
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }

            if (!empty($insertData)) {
                DB::table('images')->insertOrIgnore($insertData);

                if ($this->batch()) {
                    $this->batch()->add([
                        new StoreImageJob($this->company, $this->products)
                    ]);
                }
            }
        }
    }

    public function tags()
    {
        return ['product:store-product'];
    }
}
