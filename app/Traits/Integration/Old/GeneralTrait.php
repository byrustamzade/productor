<?php

namespace App\Traits\Integration\Old;

use Illuminate\Support\Facades\Storage;

trait GeneralTrait
{
    public function urlXmlToArray($fileUrl)
    {
        return $this->toArray($fileUrl);
    }

    public function xmlToArray($fileName)
    {
        return $this->toArray(Storage::disk('public')->path($fileName));
    }

    private function toArray($file)
    {
        $fileData = file_get_contents($file);
        $fileData = simplexml_load_string($fileData, null, LIBXML_NOCDATA);
        $jsonData = json_encode($fileData);

        return json_decode($jsonData, true);
    }
}
