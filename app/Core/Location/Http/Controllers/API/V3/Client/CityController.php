<?php

namespace App\Core\Location\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Core\Location\Repositories\CityRepository;
use App\Core\Location\Http\Transformers\V3\Client\CityTransformer;

class CityController extends BaseClientAPIController
{
    public function __construct(private CityRepository $cityRepository, private CityTransformer $cityTransformer)
    {
        parent::__construct($this->cityRepository, $this->cityTransformer);
    }
}
