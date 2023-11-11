<?php

namespace App\Core\ShortLink\DTOs;

use App\Exceptions\LSPInvalidData;
use http\Exception\InvalidArgumentException;

class ShortLinkDomain
{
    public function __construct(
        public int    $id,
        public string $name
    )
    {
    }

    /*
     * Construct name
     */
    public static function fromString(string $string)
    {
        if (!str_contains($string, ',')) {
            throw new LSPInvalidData('مقدار ارسال شده یک دامنه معتبر نمیباشد.');
        }
        $data = explode(',', $string);

        return new self($data[0], $data[1]);
    }
}
