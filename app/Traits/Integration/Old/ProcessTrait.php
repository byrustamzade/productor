<?php

namespace App\Traits\Integration\Old;


trait ProcessTrait
{
    use GeneralTrait, ImageTrait, MultiProductTrait;

    private $fields = [
        'code', 'name', 'discount_price',
        'barcode', 'quantity', 'description', 'size',
        'color'
    ];

    private $settings = [];

    private function multiArrayGetData($array, $propKey = '', $firstLoop = 0, $lastLoopKey = '')
    {
        if (!is_array($array)) {
            return false;
        }

        $result = [];

        foreach ($array as $key => $value) {
            if (is_array($value) && !empty($value)) {
                if ($firstLoop === 0) {
                    $propKey = $key;
                    $firstLoop = 1;
                }
                if (is_numeric($key)) {
                    $propKey = $key;
                    $firstLoop = 1;
                } else {
                    $lastLoopKey = $key;
                }
                $data = $this->multiArrayGetData($value, $propKey, $firstLoop, $lastLoopKey);
                $result = array_merge_recursive($result, $data);
            } else {
                $key = $lastLoopKey !== '' ? $lastLoopKey . '.' . $key : $key;
                $result[$key] = $value;
            }
        }
        return $result;
    }

    private function getArrayData(array $arr, $key)
    {
        if ($key) {
            $products = array_key_exists($key, $arr) ?
                $arr[$key] : [];
        } else {
            $products = $arr;
        }
        return $products;
    }

    private function prepareStoreData($settings, $products)
    {
        $result = collect();
        $this->settings = $settings;
        $multiProduct = array_key_exists('multi_product', $settings) ? $settings['multi_product'] : true;
        if (!$multiProduct) {
            foreach ($products as $product) {
                $arr = collect();
                dd($product);
                $singleArr = $this->multiArrayGetData($product);
                dd($singleArr);

                $code = $singleArr[$settings['code']] ?? null;
                $barcode = $singleArr[$settings['barcode']] ?? null;
                $name = $singleArr[$settings['name']] ?? null;
                $price = $singleArr[$settings['price']] ?? null;
                $discountPrice = $singleArr[$settings['discount_price']] ?? null;
                $quantity = $singleArr[$settings['quantity']] ?? null;
                $description = $singleArr[$settings['description']] ?? null;
                $size = $singleArr[$settings['size']] ?? null;
                $color = $singleArr[$settings['color']] ?? null;
                $images = $this->getProductImages($singleArr, $settings['images']);
                $category = $this->getCategories($singleArr, $settings['categories']);

                $values = compact([
                    'code', 'barcode', 'name', 'price', 'discountPrice',
                    'quantity', 'description', 'size', 'color', 'images',
                    'category'
                ]);

                $arr = $this->putDataToArr($arr, $values);
                $result->push($arr);
            }
        } else {
            $barcodeKeys = $this->getBarcodeKey($settings);
            foreach ($products as $key => $product) {
                if ($key === 3) {
                    dd($product);
                    $singleArr = $this->multiArrayGetData($product);
                    dd($singleArr);

                    foreach ($barcodeKeys as $barcodeKey) {
                        if (strpos($barcodeKey, 'mt_') !== false) {
                            $barcodeKey = getBeetweenStrings($barcodeKey, 'mt_', '_mt');
                            if (array_key_exists($barcodeKey, $singleArr) && is_array($singleArr[$barcodeKey])) {
                                $this->multipleProductVariants($singleArr, $barcodeKey, $result);
                            } else {
                                $result->push($this->getProductData($singleArr, $settings, null));
                            }
                        } else {
                            if (array_key_exists($barcodeKey, $singleArr)) {
                                if (!is_array($singleArr[$barcodeKey])) {
                                    $result->push($this->getProductData($singleArr, $settings, null));
                                } else {
                                    $this->multipleProductVariants($singleArr, $barcodeKey, $result);
                                }
                            }
                        }
                    }
                }
            }
        }
        return $result;
    }

    private function getCategories(array $arr, $categoryKey)
    {
        if (empty($categoryKey)) {
            return null;
        }

        if (strpos($categoryKey, '#n#') !== false) {
            $category = '';
            $breaker = 0;
            $counter = 0;

            while ($counter < 40) {
                $key = str_replace("#n#", $counter, $categoryKey);
                if (array_key_exists($key, $arr) && !empty($arr[$key])) {
                    $category .= $arr[$key] . ' >> ';
                } else {
                    $breaker++;
                }
                if ($breaker > 2) {
                    break;
                }
                $counter++;
            }
            return rtrim($category, ' >> ');
        }

        if (strpos($categoryKey, '=>') !== false) {
            $cKeys = explode(" => ", $categoryKey);
            $category = '';

            foreach ($cKeys as $cKey) {
                $category .= is_string($arr[$cKey]) ? $arr[$cKey] . ' >> ' : '';
            }
            return rtrim($category, ' >> ');
        }

        return array_key_exists($categoryKey, $arr) ? $arr[$categoryKey] : '';
    }
}
