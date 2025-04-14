<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class BaseAdminAPIController extends BaseAPIController
{
    public function prepareForm(): JsonResponse
    {
        return $this->response->success($this->transformer->transformEmptyModel($this->repository->getModel()));
    }
}
