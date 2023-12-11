<?php

namespace App\Modules\CMS\Http\Controllers\API\V3;

use App\Http\Controllers\APIBaseController;
use App\Modules\CMS\Http\Repositories\PostRepository;
use App\Modules\CMS\Http\Transformers\V3\PostTransformer;

class PostController extends APIBaseController
{
    public function __construct()
    {
        parent::__construct(resolve(PostRepository::class), resolve(PostTransformer::class));
    }
}
