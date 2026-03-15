<?php

namespace App\Traits\Integration\Old;

trait ImageTrait
{
    private function getProductImages(array $arr, $imageKey)
    {
        $imageKeys = [];
        if (strpos($imageKey, '||') !== false) {
            $imageKeys = explode(' || ', $imageKey);
        }

        if (!empty($imageKeys)) {
            $res = [];
            foreach ($imageKeys as $key => $value) {
                $res = array_merge($this->getMultiImageData($arr, $value), $res);
            }
            $data = array_values(array_unique($res));
        } else {
            $data = $this->getMultiImageData($arr, $imageKey);
        }
        return $data;
    }

    private function getMultiImageData(array $arr, $imageKey)
    {
        if (strpos($imageKey, '#n#') !== false) {
            $brr = [];
            $breaker = 0;
            $counter = 0;

            while ($counter < 40) {
                $key = str_replace("#n#", $counter, $imageKey);
                if (array_key_exists($key, $arr) && !empty($arr[$key])) {
                    if (is_array($arr[$key])) {
                        foreach ($arr[$key] as $image) {
                            $brr[] = str_replace(array("\r\n", "\r", "\n", "\t", " "), '', $image);
                        }
                    } else {
                        $brr[] = str_replace(array("\r\n", "\r", "\n", "\t", " "), '', $arr[$key]);
                    }
                } else {
                    $breaker++;
                }
                if ($breaker > 2) {
                    break;
                }
                $counter++;
            }
            return $brr;
        }

        if (array_key_exists($imageKey, $arr)) {
            return is_array($arr[$imageKey]) ? $arr[$imageKey] : [$arr[$imageKey]];
        }

        return [];
    }
}
