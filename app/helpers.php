<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Feature;

function user($key = null)
{
    if (!auth()->check()) return null;

    $user = auth()->user();
    return is_null($key) ? auth()->user() : $user->$key;
}

function getBeetweenStrings($string, $start, $end)
{
    if (preg_match("/$start(.*?)$end/", $string, $match) == 1) {
        return $match[1];
    }
    return $string;
}

function getFeatures($nonCache = false)
{
    if (!$nonCache && Cache::has(today() . '_features')) {
        $features = Cache::get(today() . '_features');
    } else {
        $features = Feature::where('is_active', 1)->get();
        Cache::put(today() . '_features', $features, now()->day(1));
    }
    return $features;
}

function slugify($str, $delimiter = '-')
{
    return is_string($str) ? Str::slug($str, $delimiter) : null;
}


function multiDimensionalArraySearch($array, $key)
{
    foreach ($array as $k => $value) {
        if ($k === $key) {
            return $value;
        }
        if (is_array($value)) {
            $find = multiDimensionalArraySearch($value, $key);
            if ($find) {
                return $find;
            }
        }
    }
    return null;
}

function fatal_error()
{
    echo "fatalerror";
}

function getParentProductResponse($product)
{
    $categories = [];

    foreach (explode(' >> ', $product->category->slugged_display_name) as $index => $category) {
        $categoryNames = explode(' >> ', $product->category->display_name);
        if (array_key_exists($index, $categoryNames)) {
            $categories[$category] = $categoryNames[$index];
        }
    }

    $images = [];

    foreach ($product->images as $image) {
        $images[] = [
            'url' => !empty($image->s3_url) ? $image->s3_url : $image->original_url,
            'main_image' => optional($image->pivot)->main === 1
        ];
    }

    $response = [
        'id' => $product->id,
        'barcode' => $product->barcode,
        'code' => $product->code,
        'company' => $product->company->description,
        'brand' => $product->brand->description,
        'slug' => $product->slug,
        'categories' => $categories,
        'category_display_name' => $product->category->display_name,
        'price' => $product->price,
        'discount_price' => $product->discount_price,
        'quantity' => $product->quantity,
        'images' => $images,
        'gender' => $product->gender->slugged_display_name,
        'approved' => $product->approved
    ];

    $variants = [];
    foreach ($product->variants as $variant) {
        $variants[$variant->feature->key] = $variant->display_name;
    }
    $response['variants'] = $variants;

    $children = [];
    foreach ($product->childProducts as $childProduct) {
        $categories = [];

        foreach (explode(' >> ', $childProduct->category->slugged_display_name) as $index => $category) {
            $categoryNames = explode(' >> ', $childProduct->category->display_name);
            if (array_key_exists($index, $categoryNames)) {
                $categories[$category] = $categoryNames[$index];
            }
        }

        $variants = [];
        foreach ($childProduct->variants as $variant) {
            $variants[$variant->feature->key] = $variant->display_name;
        }

        $images = [];

        foreach ($childProduct->images as $image) {
            $images[] = [
                'url' => !empty($image->s3_url) ? $image->s3_url : $image->original_url,
                'main_image' => optional($image->pivot)->main === 1
            ];
        }

        $children[] = [
            'id' => $childProduct->id,
            'company' => $childProduct->company->name,
            'brand' => $childProduct->brand->name,
            'slug' => $childProduct->slug,
            'categories' => $categories,
            'category_display_name' => $childProduct->category->display_name,
            'price' => $childProduct->price,
            'discount_price' => $childProduct->discount_price,
            'quantity' => $childProduct->quantity,
            'code' => $childProduct->code,
            'images' => $images,
            'gender' => $childProduct->gender->slugged_display_name,
            'variants' => $variants,
            'approved' => $childProduct->approved
        ];
    }
    $response['child_products'] = $children;

    $familyProducts = [];

    foreach ($product->familyProducts as $familyProduct) {
        $variants = [];
        foreach ($familyProduct->variants as $variant) {
            $variants[$variant->feature->key] = $variant->display_name;
        }

        $images = [];
        foreach ($familyProduct->images as $image) {
            $images[] = [
                'url' => !empty($image->s3_url) ? $image->s3_url : $image->original_url,
                'main_image' => optional($image->pivot)->main === 1
            ];
        }

        $familyProducts[] = [
            'id' => $familyProduct->id,
            'slug' => $familyProduct->slug,
            'price' => $familyProduct->price,
            'discount_price' => $familyProduct->discount_price,
            'quantity' => $familyProduct->quantity,
            'code' => $familyProduct->code,
            'images' => $images,
            'variants' => $variants,
            'approved' => $familyProduct->approved
        ];
    }
    $response['family_products'] = $familyProducts;

    return $response;
}

function getSingleProductReponse($product)
{
    $categories = [];
    $multiCategories = [];
    $response = [];

    if ($product && $product->category) {
        if ($product->category) {
            foreach (explode(' >> ', $product->category->slugged_display_name) as $index => $category) {
                $categoryNames = explode(' >> ', $product->category->display_name);
                if (array_key_exists($index, $categoryNames)) {
                    $categories[$category] = $categoryNames[$index];
                }
            }

            if (strpos($product->category->slugged_display_name, ' && ') !== false) {
                foreach (explode(' && ', $product->category->slugged_display_name) as $index => $categorySlug) {
                    $categoryNamesArr = explode(' && ', $product->category->display_name);
                    if (array_key_exists($index, $categoryNamesArr)) {
                        $multiCategories[$categorySlug] = $categoryNamesArr[$index];
                    }
                }
            } else {
                $multiCategories[$product->category->slugged_display_name] = $product->category->display_name;
            }
        }

        $images = [];
        foreach ($product->images as $image) {
            $images[] = [
                'url' => !empty($image->s3_url) ? $image->s3_url : $image->original_url,
                'main_image' => optional($image->pivot)->main === 1
            ];
        }

        $response = [
            'id' => $product->id,
            'barcode' => $product->barcode,
            'name' => $product->name,
            'code' => $product->code,
            'family_code' => $product->family_code,
            'company' => $product->company->description,
            'company_slug' => $product->company->name,
            'brand' => $product->brand->description,
            'brand_slug' => $product->brand->name,
            'slug' => $product->slug,
            'categories' => $categories,
            'category_display_name' => $product->category->display_name,
            'category_slugged_display_name' => $product->category->slugged_display_name,
            'multi_categories' => $multiCategories,
            'price' => $product->price,
            'discount_price' => $product->discount_price,
            'quantity' => $product->quantity,
            'images' => $images,
            'gender' => optional($product->gender)->display_name,
            'gender_slug' => optional($product->gender)->slugged_display_name,
            'approved' => $product->approved,
            'short_description' => $product->short_description,
            'long_description' => $product->long_description,
            'is_parent' => empty($product->parent_id),
            'parent_id' => $product->parent_id,
            'is_disabled' => $product->is_disabled,
            'extra_data' => $product->extra_data
        ];

        $variants = [];
        foreach ($product->variants as $variant) {
            $variants[$variant->feature->key] = [
                'slug' => $variant->slugged_display_name,
                'display_name' => $variant->display_name,
            ];
        }
        $response['variants'] = $variants;
    }


    return $response;
}

function urlExists($url)
{
    $client = new GuzzleHttp\Client();

    try {
        $client->head($url);
        return true;
    } catch (GuzzleHttp\Exception\ClientException $e) {
        return false;
    }
}

function prUrlEncode($string)
{
    $replacements = [
        '%C5%9F', '%C5%9E', '%C3%A7', '%C3%87', '%C4%B1', 'I',
        '%C3%B6', '%C3%96', '%C3%BC', '%C3%9C', '%C4%9F', '%C4%9E',
        '%C3%A4', '%C3%84', '%C3%9F', '%C4%B0'
    ];
    $entities = [
        'ş', 'Ş', 'ç', 'Ç', 'ı', 'I', 'ö', 'Ö', 'ü', 'Ü', 'ğ', 'Ğ',
        'ä', 'Ä', 'ß', 'İ'
    ];
    return str_replace($entities, $replacements, $string);
}

function priceRounder($num)
{
    if ($num == 0) {
        return 0;
    }

    $fln = $num - floor($num);
    if ($fln > 0 && $fln < 0.5) {
        $fln = 0.49;
    } else {
        $fln = 0.99;
    }

    return floor($num) + $fln;
}

function getFullTableName(Model $model)
{
    return $model->getConnection()->getTablePrefix() . $model->getTable();
}

function getConnectionName(Model $model)
{
    if (!is_null($cn = $model->getConnectionName())) {
        return $cn;
    }

    return $model->getConnection()->getName();
}

function pricePointClear($price)
{
    if (strpos($price, '.') !== false && strpos($price, ',') !== false) {
        if (strpos($price, ',') < strpos($price, '.')) {
            return str_replace(',', '', $price);
        }

        return str_replace(array('.', ','), array('', '.'), $price);
    }
    return $price;
}

function arrayKeysRecursive($array)
{
    $result = [];
    foreach ($array as $key => $value) {
        if (is_numeric($key) && is_array($value)) {
            $result[] = getDeepArrValues($value);
        }
    }
    $items = array_values(array_unique(
        array_merge(...$result)
    ));

    foreach ($items as $index => $item) {
        if (strpos($item, '@@@ >>') !== false) {
            $items[$index] = str_replace(array('@@@ >>'), array('@@@'), $item);
        }
        if (substr_count($items[$index], '@@@') > 1) {
            $items[$index] = replaceFirstRepeated(' @@@', '', $items[$index]);
        }
    }
    return $items;
}


function getDeepArrValues($array, $parentKey = "")
{
    $temp = array();

    foreach ($array as $key => $value) {
        if (!is_numeric($key) && $key !== '$') {
            if (!is_array($value) && $parentKey === "") {
                $temp[] = $key;
            } elseif (!is_array($value) && $parentKey !== "") {
                $temp[] = ltrim($parentKey, ' >> ') . " >> " . $key;
            }
        } elseif (is_numeric($key) && !is_array($value)) {
            $temp[] = ltrim($parentKey, ' >> ');
        }
        if (is_array($value)) {
            if (is_numeric($key)) {
                $preparedKey = $parentKey . " >> @@@";
            } else {
                $preparedKey = $parentKey . " >> " . $key;
            }
            $temp = array_merge($temp, getDeepArrValues($value, $preparedKey));
        }
    }
    if (empty($array)) {
        $temp[] = ltrim($parentKey, ' >> ');
    }

    return $temp;
}

function replaceFirstRepeated($search, $replace, $subject)
{
    $search = '/' . preg_quote($search, '/') . '/';
    return preg_replace($search, $replace, $subject, 1);
}

