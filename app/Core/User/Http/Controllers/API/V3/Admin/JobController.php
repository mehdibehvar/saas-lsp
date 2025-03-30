<?php

namespace App\Core\User\Http\Controllers\API\V3\Admin;

use App\Core\User\Http\Transformers\V3\Admin\JobTransformer;
use App\Core\User\Repositories\JobRepository;
use App\Http\Controllers\BaseAdminAPIController;

class JobController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(
            resolve(JobRepository::class),
            resolve(JobTransformer::class)
        );
    }
}
