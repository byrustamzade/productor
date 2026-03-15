<?php

namespace App\Traits\Validation\Product;

trait EditProductTrait
{
    private function validateProducts()
    {
        foreach ($this->products as $key => $product) {
            $this->mergeRules([
                "products.$key.barcode" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(2, $value)) {
                            $fail("The $attribute must be at least 2.");
                        }
                        if (!$this->maxValue(220, $value)) {
                            $fail("The $attribute must be less than 220.");
                        }
                    }
                ],

                "products.$key.quantity" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isInteger($value)) {
                            $fail("The $attribute must be an integer.");
                        }
                        if (!$this->minValue(0, $value)) {
                            $fail("The $attribute must be at least 0.");
                        }
                        if (!$this->maxValue(9999999, $value)) {
                            $fail("The $attribute must be less than 9999999.");
                        }
                    }
                ],

                "products.$key.price" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isNumeric($value)) {
                            $fail("The $attribute must be a number.");
                        }
                        if (!$this->minValue(0, $value)) {
                            $fail("The $attribute must be at least 0.");
                        }
                        if (!$this->maxValue(9999999.99, $value)) {
                            $fail("The $attribute must be less than 9999999.99.");
                        }
                    }
                ],

                "products.$key.discount_price" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isNumeric($value)) {
                            $fail("The $attribute must be a number.");
                        }
                        if (!$this->minValue(0, $value)) {
                            $fail("The $attribute must be at least 0.");
                        }
                        if (!$this->maxValue(9999999.99, $value)) {
                            $fail("The $attribute must be less than 9999999.99.");
                        }
                    }
                ],
            ]);
        }
    }
}
