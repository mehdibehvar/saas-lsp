<?php

namespace App\Modules\OKB\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\OKB\Repositories\OKBTopicRepository;
use App\Modules\OKB\Http\Transformers\V3\Client\OKBTopicTransformer;

class OKBTopicController extends BaseClientAPIController
{
    public function __construct(OKBTopicRepository $repository, OKBTopicTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }
}
