<?php

namespace App\Traits\Integration\Old;

trait FieldsTrait
{
    private function getFieldData(array $arr, $key, $i)
    {
        $fields = $this->getFieldKeys($key);
        foreach ($fields as $field) {
            if (array_key_exists($field, $arr)) {
                if (is_array($arr[$field])) {
                    return $arr[$field][$i] ?? null;
                } else {
                    return $arr[$field];
                }
            }
        }
        return null;
    }

    private function getFieldKeys($key)
    {
        if (strpos($this->settings[$key], '||') !== false) {
            $fieldKeys = explode(' || ', $this->settings[$key]);
        } else {
            $fieldKeys = [
                $this->settings[$key]
            ];
        }

        $result = [];
        foreach ($fieldKeys as $fieldKey) {
            $result[] = getBeetweenStrings($fieldKey, 'mt_', '_mt');
        }

        return $result;
    }
}
