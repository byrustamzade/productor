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

    public function isRequired($value, $test = "test")
    {
        if (is_bool($value))
            return true;

        if (is_numeric($value))
            return true;

        return is_string($value) ? $value !== "" : !empty($value);
    }

    public function isString($value)
    {
        return is_string($value);
    }

    public function isInteger($value)
    {
        return is_int($value);
    }

    public function isBoolean($value)
    {
        if (is_string($value))
            return $value === '1';

        if (is_int($value))
            return $value === 1;

        return is_bool($value);
    }

    public function isEmail($value)
    {
        return preg_match("/^[\w\-\.\+\!\&\?\=]+@([\w-]+\.)+[\w-]{2,10}$/", $value);
    }

    public function isGender($value)
    {
        return in_array(strtolower($value), ['m', 'w', 'M', 'W', 'ms', 'mrs']);
    }

    public function pregMatch(string $regex, $value)
    {
        return preg_match($regex, $value);
    }

    public function isUrl($value)
    {
        return preg_match("/(http|https)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/", $value);
    }
}
