<?php

namespace App\Jobs\Product;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Product\ProductFamily;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use App\Jobs\Image\StoreImageJob;
use App\Models\IntegrationField;
use App\Models\Product\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batchable;
use App\Helpers\BatchUpdate;
use App\Models\Integration;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Variant;
use App\Models\Gender;
use App\Models\Brand;

class UpdateProductJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;
    public $retryAfter = 10;
    public $tries = 5;

    private $integration, $company, $products;
    private $features, $variants, $genders, $bulkUpdates;
    private $bulkInserts, $categories, $fields;
    private $uniqueId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($integration, Collection $products)
    {
        $this->company = $integration instanceof Integration ? $integration->company : $integration;
        $this->products = $products;
        $features = Feature::all()->keyBy('key');
        $integrationFields = IntegrationField::where('is_active', true)->get();
        $this->features = $features;
        $this->fields = $integrationFields;
        $this->uniqueId = uniqid('', false);
        $this->bulkUpdates = [];
    }

    /**
     * Execute the job.
     *
     * @return void
     * @throws \Throwable
     */
    public function handle()
    {
        try {
            DB::transaction(function () {
                //Get data before insert
                $this->getVariants();
                $this->getBrands();
                $this->getGenders();
                $this->getCategories();

                //Insert process
                $this->prepareInserts();
            }, 5);

            DB::transaction(function () {
                $this->updateProducts();
            }, 5);

            DB::transaction(function () {
                $this->updateGenders();
            }, 5);

            DB::transaction(function () {
                $this->updateVariants();
            }, 5);

            DB::transaction(function () {
                $this->updateCategories();
            }, 5);

            DB::transaction(function () {
                $this->insertData();
            }, 5);

            StoreImageJob::dispatch($this->company, $this->products);
        } catch (\Throwable $e) {
            $message = 'Error: ' . $e->getMessage() . ' on line ' . $e->getLine() . ' on file ' . $e->getFile();
            Log::channel('daily')->info('Update products job error:', ['error' => $message]);
            if ($this->attempts() > 7) {
                $this->fail($e);
            } else {
                $this->release(5);
            }
        }

    }

    private function getVariants()
    {
        $featureIds = $this->features->pluck('id')->toArray();
        $this->variants = Variant::whereIn('feature_id', $featureIds)->get()
            ->groupBy('feature.key');
    }

    private function getBrands()
    {
        $this->brands = Brand::where('company_id', $this->company->id)
            ->get()
            ->keyBy('slug');
    }

    private function getGenders()
    {
        $this->genders = Gender::all()->keyBy('slug');
    }

    private function getCategories()
    {
        $productCategories = $this->products->pluck('categories')->toArray();
        $productCategories = array_filter($productCategories, function ($e) {
            return !is_array($e) || !empty($e);
        });
        $productCategories = array_values(array_unique($productCategories));
        foreach ($productCategories as $index => $category) {
            $productCategories[$index] = slugify($category);
        }

        $this->categories = Category::whereIn('slug', $productCategories)
            ->get()
            ->keyBy('slug');
    }

    private function prepareInserts()
    {
        $familyProductsUnique = [];
        foreach ($this->products as $product) {
            if (array_key_exists('id', $product)) {
                $this->bulkUpdates['enable_products'][] = $product['id'];
                if ((is_array($product) && !array_key_exists('old_update_hash', $product)) ||
                    (!array_key_exists('old_update_hash', $product) || $product['old_update_hash'] !== $product['new_update_hash'])) {

                    $category = !is_array($product['categories']) ? $this->categories->get(slugify($product['categories'])) : null;

                    $productFamilyCodeCheck = !empty($product['family_code']) && !is_array($product['family_code']);
                    $nameCheck = !empty($product['name']) && !is_array($product['name']);
                    $sDescriptionCheck = !is_array($product['short_description']);
                    $lDescriptionCheck = !is_array($product['long_description']);

                    if ($productFamilyCodeCheck && $nameCheck && $sDescriptionCheck && $lDescriptionCheck) {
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

                        $this->bulkUpdates['products'][] = [
                            'id' => $product['id'],
                            'brand_id' => $product['brand'],
                            'code' => $product['code'],
                            'family_code' => $product['family_code'],
                            'name' => $product['name'],
                            'slug' => slugify($product['name'] . '_' . $product['barcode']),
                            'discount_price' => $discountPrice,
                            'price' => $price,
                            'quantity' => max((int)$product['quantity'], 0),
                            'short_description' => $product['short_description'],
                            'long_description' => $product['long_description'],
                            'extra' => json_encode($extraData, JSON_THROW_ON_ERROR),
                            'position' => random_int(1, 2147483640),
                            'approved' => 0,
                            'updated_at' => now(),
                            'send_to_partner' => 1,
                            'disabled_at' => null,
                            'update_hash' => $product['new_update_hash']
                        ];
                    }

                    //Prepare genders
                    if (!empty($this->genders)) {
                        if (!empty($product['gender'])) {
                            $productGender = slugify($product['gender']);
                            $gender = $this->genders->get($productGender);
                            if ($gender) {
                                $this->bulkInserts['genders_mover'][] = [
                                    'unique_id' => $this->uniqueId,
                                    'product_id' => $product['id'],
                                    'gender_id' => $gender->id
                                ];
                                $this->bulkInserts['genders'][] = [
                                    'product_id' => $product['id'],
                                    'gender_id' => $gender->id
                                ];
                                $this->bulkInserts['gender_deletes'][] = $product['id'];
                            }
                        } else {
                            $gender = $product['default_gender'] ?? null;
                            if (!empty($gender)) {
                                $this->bulkInserts['genders_mover'][] = [
                                    'unique_id' => $this->uniqueId,
                                    'product_id' => $product['id'],
                                    'gender_id' => $gender
                                ];
                                $this->bulkInserts['genders'][] = [
                                    'product_id' => $product['id'],
                                    'gender_id' => $gender
                                ];
                                $this->bulkInserts['gender_deletes'][] = $product['id'];
                            } else {
                                $this->bulkInserts['genders_mover'] = [];
                            }
                        }

                    }

                    //Prepare variants
                    if (!empty($this->variants)) {
                        foreach ($this->features as $key => $feature) {
                            $variants = $this->variants[$key] ?? null;
                            $productVariant = $product[$key] ?? null;
                            $productVariant = slugify($productVariant);
                            if (!empty($variants)) {
                                $productVariant = $variants->keyBy('slug')->get($productVariant);
                                if ($productVariant) {
                                    $this->bulkInserts['variants_mover'][] = [
                                        'unique_id' => $this->uniqueId,
                                        'product_id' => $product['id'],
                                        'variant_id' => $productVariant->id
                                    ];
                                    $this->bulkInserts['variants'][] = [
                                        'product_id' => $product['id'],
                                        'variant_id' => $productVariant->id
                                    ];
                                    $this->bulkInserts['variant_deletes'][] = $product['id'];
                                }
                            }
                        }
                    }

                    //Prepare family code
                    if (!empty($product['family_code']) && !in_array($product['id'], $familyProductsUnique, true)) {
                        $this->bulkInserts['family_products'][] = [
                            'company_id' => $this->company->id,
                            'brand_id' => $product['brand'],
                            'product_id' => $product['id'],
                            'name' => $product['family_code'],
                            'created_at' => now(),
                            'updated_at' => now()
                        ];
                        $this->bulkInserts['family_product_deletes'][] = $product['id'];
                    }

                    //Prepare categories
                    if (!empty($this->categories)) {
                        if ($category) {
                            $this->bulkInserts['categories_mover'][] = [
                                'unique_id' => $this->uniqueId,
                                'product_id' => $product['id'],
                                'category_id' => $category->id
                            ];
                            $this->bulkInserts['categories'][] = [
                                'product_id' => $product['id'],
                                'category_id' => $category->id
                            ];
                            $this->bulkInserts['category_deletes'][] = $product['id'];
                        }
                    }

                    $this->bulkInserts['updated_products'][] = $product['id'];
                }
            }
        }
    }

    private function updateGenders()
    {
        //Insert genders
        if (is_array($this->bulkInserts) && array_key_exists('genders', $this->bulkInserts)) {
            DB::table('product_genders')->whereIn('product_id', $this->bulkInserts['gender_deletes'])->delete();
            DB::table('product_genders')->insert(array_unique($this->bulkInserts['genders'], SORT_REGULAR));
        }
    }

    private function updateVariants()
    {
        if (is_array($this->bulkInserts) && array_key_exists('variants', $this->bulkInserts)) {
            DB::table('product_variants')->whereIn('product_id', $this->bulkInserts['variant_deletes'])->delete();
            DB::table('product_variants')->insert(array_unique($this->bulkInserts['variants'], SORT_REGULAR));
        }
    }

    private function updateCategories()
    {
        if (is_array($this->bulkInserts) && array_key_exists('categories', $this->bulkInserts)) {
            DB::table('product_categories')->whereIn('product_id', $this->bulkInserts['category_deletes'])->delete();
            DB::table('product_categories')->insert(array_unique($this->bulkInserts['categories'], SORT_REGULAR));
        }
    }

    private function insertData()
    {
        if (is_array($this->bulkInserts) && array_key_exists('family_products', $this->bulkInserts)) {
            ProductFamily::upsert(array_unique($this->bulkInserts['family_products'], SORT_REGULAR), ['product_id'], ['name']);
        }
    }

    private function updateProducts()
    {
        if (is_array($this->bulkUpdates) && array_key_exists('products', $this->bulkUpdates) && !empty($this->bulkUpdates['products'])) {
            $batchUpdate = new BatchUpdate();
            $batchUpdate->update(new Product, $this->bulkUpdates['products'], 'id');
        }
        if (is_array($this->bulkUpdates) && array_key_exists('enable_products', $this->bulkUpdates)
            && !empty($this->bulkUpdates['enable_products'])) {
            DB::table('products')->whereIn('id', $this->bulkUpdates['enable_products'])
                ->update(['is_disabled' => 0]);
        }
    }

    private function moveInsertedData()
    {
        if (array_key_exists('updated_products', $this->bulkInserts) && !empty($this->bulkInserts['updated_products'])) {
            //Genders move
            if (array_key_exists('genders_mover', $this->bulkInserts)) {
                DB::table('product_genders')
                    ->leftJoin('product_gender_movers', function ($join) {
                        $join->on('product_genders.product_id', '=', 'product_gender_movers.product_id')
                            ->on('product_genders.gender_id', '=', 'product_gender_movers.gender_id');
                    })
                    ->whereNull('product_gender_movers.gender_id')
                    ->whereIn('product_genders.product_id', $this->bulkInserts['updated_products'])
                    ->delete();
                DB::table('product_gender_movers')->where('unique_id', $this->uniqueId)->delete();
            }

            //Variant move
            if (array_key_exists('variants_mover', $this->bulkInserts)) {
                DB::table('product_variants')
                    ->leftJoin('product_variant_movers', function ($join) {
                        $join->on('product_variants.product_id', '=', 'product_variant_movers.product_id')
                            ->on('product_variants.variant_id', '=', 'product_variant_movers.variant_id');
                    })
                    ->whereNull('product_variant_movers.variant_id')
                    ->whereIn('product_variants.product_id', $this->bulkInserts['updated_products'])
                    ->delete();
                DB::table('product_variant_movers')->where('unique_id', $this->uniqueId)->delete();
            }

            //Category move
            if (array_key_exists('categories_mover', $this->bulkInserts)) {
                DB::table('product_categories')
                    ->leftJoin('product_category_movers', function ($join) {
                        $join->on('product_categories.product_id', '=', 'product_category_movers.product_id')
                            ->on('product_categories.category_id', '=', 'product_category_movers.category_id');
                    })
                    ->whereNull('product_category_movers.category_id')
                    ->whereIn('product_categories.product_id', $this->bulkInserts['updated_products'])
                    ->delete();
                DB::table('product_category_movers')->where('unique_id', $this->uniqueId)->delete();
            }
        }
    }

    public function tags()
    {
        return ['product:update-product'];
    }
}
