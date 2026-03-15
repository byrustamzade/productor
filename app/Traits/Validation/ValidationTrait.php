<?php

namespace App\Traits\Validation;

trait ValidationTrait
{
    public function isNumeric($value)
    {
        return is_numeric($value);
    }

    public function isArray($value)
    {
        return is_array($value);
    }

    public function maxValue($max, $value)
    {
        if (is_array($value))
            return count($value) <= $max;

        return is_string($value) ? strlen($value) <= $max : $value <= $max;
    }

    public function minValue($min, $value)
    {
        if (is_array($value))
            return count($value) >= $min;

        return is_string($value) ? strlen($value) >= $min : $value >= $min;
    }

    public function isString($value)
    {
        return is_string($value);
    }

    public function isInteger($value)
    {
        return is_int($value);
    }
}
