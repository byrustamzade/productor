<?php

namespace App\Traits\Integration;

trait CategoryTrait
{
    /**
     * @throws \JsonException
     */
    private function getCategories(array $arr, $categoryKey)
    {
        if (empty($categoryKey)) {
            return null;
        }
        $category = '';

        if ($this->defaultGender && (!array_key_exists('gender', $arr) || empty($arr['gender']))) {
            $category = $this->defaultGender . ' >> ';
        }

        $value = $this->getFieldData($arr, $categoryKey);

        if (is_array($value)) {
            $message = "<h3>Integration problem. Category format is wrong for:</h3><span style='display:none'>";
            $message .= uniqid('', true) . "</span><br>" . json_encode($arr, JSON_THROW_ON_ERROR);
            throw new \RuntimeException($message);
        }

        return $category . $value;
    }
}
