<?php

namespace App\Modules\CMS\Http\Controllers\API\V3\Admin;

use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\CMS\Repositories\PostRepository;
use App\Modules\CMS\Http\Transformers\V3\Admin\PostTransformer;
use App\Modules\CMS\Http\Requests\V3\Admin\PostStoreRequest;
use App\Modules\CMS\Http\Requests\V3\Admin\PostUpdateRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\JsonResponse;

class PostController extends BaseAdminAPIController
{
    public function __construct()
    {
        parent::__construct(resolve(PostRepository::class), resolve(PostTransformer::class));
    }

    public function store(FormRequest $request): JsonResponse
    {
        return parent::store(resolve(PostStoreRequest::class));
    }

    public function update(int $id, FormRequest $request): JsonResponse
    {
        return parent::update($id, resolve(PostUpdateRequest::class));
    }
}
