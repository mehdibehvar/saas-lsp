<?php

namespace App\Transformers;

use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use League\Fractal\Resource\Collection;

class PriceTransformer extends BaseTransformer {
    public float $main;
    public string $human;
    public string $readable;
    public string $currency;

    public function transform($price): array|Collection
    {

        $this->main = $price;
        $this->human = number_format($price) .  " تومان";
        $this->readable = number_format($price);
        $this->currency = "تومان";

        return [
            'main' => $this->main,
            'human' => $this->human,
            'readable' => $this->readable,
            'currency' => $this->currency,
        ];
    }
}
