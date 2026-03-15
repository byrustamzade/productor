<?php

namespace App\Traits\Integration;

trait SingleProductTrait
{
    private function getSingleProduct(array $products)
    {
        $result = collect();
        foreach ($products as $product) {
            $arr = $this->getSingleProductData($product);
            $result->push($arr);
        }
        return $result;
    }

    private function getSingleProductData($product)
    {
        $arr = collect();
        $code = $product[$this->codeKey] ?? null;
        $barcode = $product[$this->barcodeKey] ?? null;
        $name = $product[$this->nameKey] ?? null;
        $price = $product[$this->priceKey] ?? null;
        $discountPrice = $product[$this->discountPriceKey] ?? null;
        $quantity = $product[$this->quantityKey] ?? null;
        $description = $product[$this->descriptionKey] ?? null;
        $size = $product[$this->sizeKey] ?? null;
        $color = $product[$this->colorKey] ?? null;
        $images = $this->getFieldData($product, $this->imagesKey);
        $category = $this->getCategories($product, $this->categoriesKey);

        $values = compact([
            'code', 'barcode', 'name', 'price', 'discountPrice',
            'quantity', 'description', 'size', 'color', 'images',
            'category'
        ]);

        return $this->putDataToArr($arr, $values);
    }
}
