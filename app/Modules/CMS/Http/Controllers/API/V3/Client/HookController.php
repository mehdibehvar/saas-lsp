<?php

declare(strict_types=1);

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

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Criteria\RequestCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookUsage;
use App\Modules\CMS\Enums\HookStatus;
use App\Modules\CMS\Http\Requests\V3\Client\HookSignalRequest;
use App\Modules\CMS\Http\Transformers\V3\Client\HookTransformer;
use App\Modules\CMS\Repositories\HookRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HookController extends BaseClientAPIController
{
    public function __construct(
        private HookRepository  $hookRepository,
        private HookTransformer $hookTransformer
    )
    {
        parent::__construct($this->hookRepository, $this->hookTransformer);
    }

    public function show(int|string $slug, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository
            ->where('slug', $slug)
            ->where('status', HookStatus::Published)
            ->first();

        if(!$model){
            return $this->response->notFound();
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function customSignal(int $id, HookSignalRequest $request): JsonResponse
    {
        /** @var Hook $hook **/
        $hook = $this->repository->find($id);

        match($request->get('type')){
            'view' => $hook->addView(1)->save(),
        };

        $url = $request->get('url');
        dispatch(function () use ($hook, $url){
            if($url){
                HookUsage::log($hook, $url);
            }
        })->afterResponse();

        return $this->response->success();
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have store method
       // If you want to overwrite store method un-comment it:
    public function store(FormRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, HookUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }
    */
}
