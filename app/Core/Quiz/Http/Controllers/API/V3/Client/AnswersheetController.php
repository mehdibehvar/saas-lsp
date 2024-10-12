<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Quiz\Http\Controllers\API\V3\Client;

use App\Core\Quiz\Http\Requests\V3\Client\AnswersheetStoreRequest;
use App\Core\Quiz\Http\Transformers\V3\Client\AnswersheetTransformer;
use App\Core\Quiz\Repositories\AnswersheetRepository;
use App\Core\Quiz\Services\NewAnswersheetService;
use App\Http\Controllers\BaseClientAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AnswersheetController extends BaseClientAPIController
{
    public function __construct(AnswersheetRepository $answersheetRepository, AnswersheetTransformer $answersheetTransformer)
    {
        parent::__construct($answersheetRepository, $answersheetTransformer);
    }

    public function store(AnswersheetStoreRequest $request): JsonResponse
    {
        $model = resolve(NewAnswersheetService::class)->startAnswersheet(Auth::user(), $request->quiz_id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }
}
