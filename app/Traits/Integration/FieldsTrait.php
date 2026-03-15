<?php

namespace App\Traits\Integration;

trait FieldsTrait
{
    private function getFieldData(array $product, $searchedKey, $variantValues = [])
    {
        $fields = $this->getOrFieldKeys($searchedKey);
        if (count($fields) > 1) {
            $response = null;
            foreach ($fields as $field) {
                $response = $this->getVariantFieldData($product, $field, $variantValues);

                if ($response !== null && !is_array($response)) {
                    return $response;
                }

                if (empty($response) && strpos($field, '#n#') !== false) {
                    $response = $this->getNumericFieldData($product, $field);
                }

                if (empty($response) && array_key_exists($field, $product)) {
                    $response = $product[$field];
                }

                if (!empty($response) && !is_array($response)) {
                    return $response;
                }
            }
            return $response;
        }

        if (strpos($searchedKey, '=>') !== false) {
            $cKeys = explode(" => ", $searchedKey);
            $response = null;

            foreach ($cKeys as $cKey) {
                if (array_key_exists($cKey, $product)) {
                    $response .= is_string($product[$cKey]) ? $product[$cKey] . ' >> ' : '';
                } else {
                    $vData = $this->getVariantFieldData($product, $cKey, $variantValues);
                    $response .= is_string($vData) ? $vData . ' >> ' : '';
                }
            }
            return rtrim($response, ' >> ');
        }

        $response = $this->getVariantFieldData($product, $searchedKey, $variantValues);

        if (is_array($response) && empty($response)) {
            return null;
        }
        return $response;
    }

    private function getVariantFieldData(array $product, $searchedKey, $variantValues = [])
    {
        if (!empty($variantValues) && strpos($searchedKey, '#variants#') !== false) {
            $fieldKeys = $this->getArrFieldKeys($searchedKey);

            foreach ($fieldKeys as $fieldKey) {
                if ($fieldKey === '#variants#') {
                    continue;
                }

                if (is_numeric($fieldKey)) {
                    $fieldKey = (int)$fieldKey;
                }

                if (is_array($variantValues) && array_key_exists($fieldKey, $variantValues)) {
                    $variantValues = $variantValues[$fieldKey];
                }

                if (strpos($fieldKey, '=>') !== false) {
                    return $this->getMultiFieldData($variantValues, $fieldKey);
                }

                if (strpos($fieldKey, '#n#') !== false) {
                    return $this->getNumericFieldData($variantValues, $fieldKey);
                }

                if (strpos($fieldKey, '@@@') !== false) {
                    return $this->getMultiArrayFieldData($variantValues, $searchedKey);
                }
            }
            return $variantValues ?? null;
        }

        if (strpos($searchedKey, '=>') !== false) {
            return $this->getMultiFieldData($product, $searchedKey);
        }

        $fieldKeys = $this->getArrFieldKeys($searchedKey);

        if (count($fieldKeys) > 1) {
            foreach ($fieldKeys as $key => $fieldKey) {
                if ($fieldKey === null) {
                    return null;
                }

                if ($fieldKey === '#variants#') {
                    continue;
                }

                if (is_array($product)) {
                    if (!array_key_exists($fieldKey, $product) && $key === count($fieldKeys) - 1) {
                        return null;
                    }

                    if (!empty($product) && array_key_exists($fieldKey, $product)) {
                        $product = $product[$fieldKey];
                    }
                }

                if (strpos($fieldKey, '=>') !== false) {
                    return $this->getMultiFieldData($product, $fieldKey);
                }

                if (strpos($fieldKey, '#n#') !== false) {
                    return $this->getNumericFieldData($product, $fieldKey);
                }
            }
            return $product;
        }

        if (strpos($searchedKey, '#n#') !== false) {
            return $this->getNumericFieldData($product, $searchedKey);
        }

        if (array_key_exists($searchedKey, $product)) {
            return !empty($product[$searchedKey]) ? $product[$searchedKey] : null;
        }
        return null;
    }

    private function getNumericFieldData(array $product, $fieldKey)
    {
        $numericFields = $this->getNumericFieldKeys($fieldKey);

        $result = [];
        foreach ($numericFields as $numericField) {
            if (array_key_exists($numericField, $product)) {
                $result[] = $product[$numericField];
            }
        }
        return !empty($result) ? $result : null;
    }

    private function getNumericFieldKeys($key)
    {
        if (strpos($key, '#n#') !== false) {
            $counter = 0;
            $fieldKeys = [];
            while ($counter < 25) {
                $fieldKeys[] = str_replace("#n#", $counter, $key);
                $counter++;
            }
        } else {
            $fieldKeys = [
                $key
            ];
        }

        return $fieldKeys;
    }

    private function getOrFieldKeys($key)
    {
        if (strpos($key, '||') !== false) {
            $fieldKeys = explode(' || ', $key);
        } else {
            $fieldKeys = [
                $key
            ];
        }

        return $fieldKeys;
    }

    /**
     * @throws \JsonException
     */
    private function getArrFieldKeys($key)
    {
        if (strpos($key, '>>') !== false) {
            $fieldKeys = explode(' >> ', $key);
        } else {
            $fieldKeys = [
                $key
            ];
        }

        return $fieldKeys;
    }

    private function getMultiArrayFieldData($items, $key)
    {
        $fieldKey = explode('@@@ ', $key)[1];
        foreach ($items as $item) {
            if (is_array($item) && array_key_exists($fieldKey, $item)) {
                return $item[$fieldKey];
            }
        }
        return null;
    }

    private function getMultiFieldData($items, $key)
    {
        $cKeys = explode(" => ", $key);
        $category = '';

        foreach ($cKeys as $cKey) {
            if (strpos($key, '>>') !== false) {
                $category .= $this->getVariantFieldData($items, $cKey) . ' >> ';
            } else {
                $category .= array_key_exists($cKey, $items) && is_string($items[$cKey]) ? $items[$cKey] . ' >> ' : '';
            }
        }
        return rtrim($category, ' >> ');
    }
}
