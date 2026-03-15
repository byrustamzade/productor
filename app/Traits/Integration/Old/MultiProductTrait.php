<?php

namespace App\Traits\Integration\Old;

use Illuminate\Support\Collection;

trait MultiProductTrait
{
    use FieldsTrait;

    private function getProductData($singleArr, $settings, $i)
    {
        $arr = collect();

        $code = $this->getFieldData($singleArr, 'code', $i);
        $name = $this->getFieldData($singleArr, 'name', $i);
        $price = $this->getFieldData($singleArr, 'price', $i);
        $discountPrice = $this->getFieldData($singleArr, 'discount_price', $i);
        $barcode = $this->getFieldData($singleArr, 'barcode', $i);
        $quantity = $this->getFieldData($singleArr, 'quantity', $i);
        $description = $this->getFieldData($singleArr, 'description', $i);
        $size = $this->getFieldData($singleArr, 'size', $i);
        $color = $this->getFieldData($singleArr, 'color', $i);
        $images = $this->getProductImages($singleArr, $settings['images']);
        $category = $this->getCategories($singleArr, $settings['categories']);

        $values = compact([
            'code', 'barcode', 'name', 'price', 'discountPrice',
            'quantity', 'description', 'size', 'color', 'images',
            'category'
        ]);

        return $this->putDataToArr($arr, $values);
    }

    private function multipleProductVariants(array $arr, $barcodeKey, $result)
    {
        $total = is_array($arr[$barcodeKey]) ? count($arr[$barcodeKey]) : 0;
        for ($i = 0; $i < $total; $i++) {
            $content = $this->getProductData($arr, $this->settings, $i);
            if (!$content->isEmpty()) {
                $result->push($content);
            }
        }
    }

    private function putDataToArr(Collection $arr, $fields)
    {
        foreach ($fields as $key => $value) {
            $arr->put($key, $value);
        }

        return $arr;
    }

    private function getBarcodeKey($settings)
    {
        if (strpos($settings['barcode'], '||') !== false) {
            $barcodes = explode(' || ', $settings['barcode']);
        } else {
            $barcodes = [
                $settings['barcode']
            ];
        }

        return $barcodes;
    }
}
