<?php

namespace App\Modules\LMS\Faculty\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\LMS\Faculty\Repositories\ProductFacultyRepository;
use App\Modules\LMS\Faculty\Http\Transformers\V3\Client\ProductFacultyTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductFacultyController extends BaseClientAPIController
{
    public function __construct(ProductFacultyRepository $repository, ProductFacultyTransformer $transformer)
    {
        parent::__construct($repository, $transformer);
    }

    public function show(int|string $identifier, Request $request, ?string $field = 'user_id'): JsonResponse
    {
        return parent::show($identifier, $request, $field);
    }
}
