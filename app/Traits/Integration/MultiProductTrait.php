<?php

namespace App\Traits\Integration;

trait MultiProductTrait
{
    use FieldsTrait;

    private function getMultiProduct(array $products)
    {
        $result = collect();
        foreach ($products as $product) {
            $vKey = $this->settings['variants'];
            $variantsKeys = $this->getArrFieldKeys($vKey);
            if (!empty($variantsKeys) && is_array($product) && array_key_exists($variantsKeys[0], $product)) {
                $variants = $product;
                foreach ($variantsKeys as $variantKey) {
                    if (is_array($variants) && array_key_exists($variantKey, $variants)) {
                        $variants = $variants[$variantKey];
                    } else {
                        $variants = [];
                    }
                }
                if (array_key_exists(0, $variants)) {
                    foreach ($variants as $variant) {
                        $content = $this->getMultiProductData($product, $variant);
                        $content ? $result->push($content) : null;
                    }
                } else {
                    $content = $this->getMultiProductData($product, $variants);
                    $content ? $result->push($content) : null;
                }
                $product['variants'] = $variants;
            } else {
                $content = $this->getMultiProductData($product, []);
                $content ? $result->push($content) : null;
            }
        }
        return $result;
    }

    private function getMultiProductData($product, $variant)
    {
        $result = collect();
        $values = [];

        foreach ($this->fields as $field) {
            if ($field->api_show) {
                $fieldKey = $this->settings[$field->key] ?? null;
                if ($fieldKey) {
                    if ($field->type === 'image') {
                        $imagesData = $this->getFieldData($product, $fieldKey, $variant);
                        $images = [];
                        if (is_array($imagesData)) {
                            foreach ($imagesData as $image) {
                                $image = is_array($image) ? null : str_replace(array("\r\n", "\r", "\n", "\t", " "), '', $image);

                                if (!is_array($image)) {
                                    if (!empty($this->integration->image_base_url)) {
                                        $image = rtrim($this->integration->image_base_url) . '/' . ltrim($image, '/');
                                    }
                                    $images[] = $image;
                                }
                            }
                        } else {
                            $image = str_replace(array("\r\n", "\r", "\n", "\t", " "), '', $imagesData);

                            if (!is_array($image)) {
                                if (!empty($this->integration->image_base_url)) {
                                    $image = rtrim($this->integration->image_base_url) . '/' . ltrim($image, '/');
                                }
                                $images[] = $image;
                            }
                        }
                        $values[$field->key] = array_filter($images);
                    } elseif ($field->type === 'category') {
                        $values[$field->key] = $this->getCategories($product, $fieldKey);
                    } elseif ($field->type === 'brand') {
                        $values[$field->key] = $this->getFieldData($product, $fieldKey);
                    } else {
                        $values[$field->key] = $this->getFieldData($product, $fieldKey, $variant);
                    }
                } else {
                    $values[$field->key] = null;
                }
            }
        }

        return !empty($values) ? $this->putDataToArr($result, $values) : null;
    }
}
