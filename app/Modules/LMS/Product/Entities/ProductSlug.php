<?php

namespace App\Modules\LMS\Product\Entities;

use App\Exceptions\LSPInvalidData;

final class ProductSlug
{

    public function __construct(private string $slug)
    {
        $this->validateSlug($this->slug);
    }

    private function validateSlug(string $slug):void
    {
        if(!preg_match("/^[a-zA-Z0-9\-]+$/",$slug))
        {
            throw new LSPInvalidData('The product slug is not valid!');
        }
    }

    public static function fromString(string $slug):ProductSlug
    {
        return  new self($slug);
    }

    public function __toString():string
    {
        return  $this->slug;
    }

    public function asString():string
    {
        return $this->slug;
    }
}
