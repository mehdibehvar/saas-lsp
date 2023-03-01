<?php

namespace App\Utilities;

class Url
{
    public static function getHost($referer)
    {
        $dataRef = parse_url($referer);

        return isset($dataRef['host']) ? $dataRef['host'] : null;
    }
}