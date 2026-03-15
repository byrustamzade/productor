<?php

namespace App\Traits\Validation\Product;

trait CreateProductTrait
{
    private function validateProducts()
    {
        $features = getFeatures();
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

                "products.$key.code" => [
                    'sometimes',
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

                "products.$key.name" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(2, $value)) {
                            $fail("The $attribute must be at least 2.");
                        }
                        if (!$this->maxValue(740, $value)) {
                            $fail("The $attribute must be less than 740.");
                        }
                    }
                ],

                "products.$key.short_description" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(2, $value)) {
                            $fail("The $attribute must be at least 2.");
                        }
                        if (!$this->maxValue(10000, $value)) {
                            $fail("The $attribute must be less than 10000.");
                        }
                    }
                ],

                "products.$key.long_description" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(2, $value)) {
                            $fail("The $attribute must be at least 2.");
                        }
                    }
                ],

                "products.$key.categories" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(2, $value)) {
                            $fail("The $attribute must be at least 2.");
                        }
                        if (!$this->maxValue(740, $value)) {
                            $fail("The $attribute must be less than 740.");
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

                "products.$key.gender" => [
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

                "products.$key.brand" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isString($value)) {
                            $fail("The $attribute must be a string.");
                        }
                        if (!$this->minValue(1, $value)) {
                            $fail("The $attribute must be at least 1.");
                        }
                        if (!$this->maxValue(220, $value)) {
                            $fail("The $attribute must be less than 220.");
                        }
                    }
                ],

                "products.$key.images" => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (!$this->isArray($value)) {
                            $fail("The $attribute must be an array.");
                        }
                        if (!$this->minValue(1, $value)) {
                            $fail("The $attribute must be at least 1.");
                        }
                    }
                ],

                "products.$key.images.*" => [
                    'url'
                ]
            ]);

            foreach ($features as $feature) {
                if (array_key_exists($feature->key, $product)) {
                    $this->mergeRules([
                        "products.$key." . $feature->key => [
                            'required',
                            function ($attribute, $value, $fail) {
                                if (!$this->isString($value)) {
                                    $fail("The $attribute must be a string.");
                                }
                                if (!$this->minValue(1, $value)) {
                                    $fail("The $attribute must be at least 2.");
                                }
                                if (!$this->maxValue(220, $value)) {
                                    $fail("The $attribute must be less than 740.");
                                }
                            }
                        ]
                    ]);
                }
            }
        }
    }
}
