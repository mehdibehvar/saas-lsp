<?php

namespace App\Core\General\Utilities;

use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use stdClass;

class UrlParser
{
    public static function parse(Model|stdClass|array $data, string $url): string
    {
        if ($data instanceof stdClass) {
            $data = (array)$data;
        }
        if ($data instanceof Model) {
            $data = $data->toArray();
        }

        foreach ($data as $key => $value) {
            if (str_contains($url, "{{{$key}}}")) {
                $value = urlencode($value);
                $url = str_replace("{{{$key}}}", $value, $url);
            }
        }

        return $url;
    }
}
