<?php

namespace App\Modules\HR\Shared\Http\Controllers\API\V3\Client;

use App\Http\Controllers\BaseClientAPIController;
use App\Modules\HR\Shared\Repositories\JobPositionRepository;
use App\Modules\HR\Shared\Http\Transformers\V3\Client\JobPositionTransformer;

class JobPositionController extends BaseClientAPIController
{
    public function __construct(JobPositionRepository $repository,JobPositionTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }
}
