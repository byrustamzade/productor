<?php

namespace App\Traits\Integration;

use App\Models\IntegrationField;
use App\Models\Integration;
use App\Models\Brand;

trait ProcessTrait
{
    use GeneralTrait, SingleProductTrait, MultiProductTrait, ImageTrait, CategoryTrait;

    private $settings = [];
    private $integration = [];
    private $fields;
    private $defaultGender = null;

    private function getArrayData($arr, $key = null)
    {
        if (is_array($arr) && count($arr) > 5) {
            return $arr;
        }
        if (is_array($arr) && array_keys($arr)) {
            foreach (array_keys($arr) as $arrayKey) {
                if (is_array($arr[$arrayKey]) && !empty($arr[$arrayKey])) {
                    $data = $this->getArrayData($arr[$arrayKey]);
                    if (is_array($data) && count($data) > 3) {
                        return $data;
                    }
                }
            }
        }

        $recursiveKey = !empty($arr) && is_array($arr) ? array_keys($arr)[0] : null;
        return $recursiveKey !== null ? $this->getArrayData($arr[$recursiveKey]) : $arr;
    }

    private function getData($integration, $products)
    {
        $this->settings = $integration->parameters;
        $this->integration = $integration;

        if ($integration instanceof Integration) {
            $brand = Brand::where('company_id', $integration->company_id)
                ->first();
            if ($brand && $brand->gender) {
                $this->defaultGender = $brand->gender->name;
            }
        }

        $this->fields = IntegrationField::where('is_active', 1)
            ->where('key', '!=', 'family_code_index')
            ->orderBy('order')
            ->get();

        return $this->getMultiProduct($products);
    }

    private function prepareKeys()
    {
        foreach ($this->settings as $key => $value) {
            if ($key === 'discount_price') {
                $this->discountPriceKey = $value;
            } else {
                $this->{$key . 'Key'} = $value;
            }
        }
    }
}
