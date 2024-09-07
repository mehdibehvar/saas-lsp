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

namespace App\Core\Attribute\Http\Controllers\API\V3\Admin;

use App\Core\Attribute\DTOs\AttributeSaveServiceDTO;
use App\Core\Attribute\Entities\Attribute;
use App\Core\Attribute\Enums\AttributeTemplate;
use App\Core\Attribute\Http\Requests\V3\Admin\AttributeForTermRequest;
use App\Core\Attribute\Http\Requests\V3\Admin\AttributeStoreRequest;
use App\Core\Attribute\Http\Requests\V3\Admin\AttributeUpdateRequest;
use App\Core\Attribute\Http\Transformers\V3\Admin\AttributeTransformer;
use App\Core\Attribute\Repositories\AttributeRepository;
use App\Core\Attribute\Services\AttributeSaveService;
use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\Term\Entities\Term;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttributeController extends BaseAdminAPIController
{
    public function __construct(
        private AttributeRepository  $attributeRepository,
        private AttributeTransformer $attributeTransformer,
        private TermRepository       $termRepository
    )
    {
        parent::__construct($this->attributeRepository, $this->attributeTransformer);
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

    /* // in base controller we have show method
       // If you want to overwrite show method un-comment it:
    public function show(int $id, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::show($id, $request);
    }
    */

    public function store(AttributeStoreRequest $request): JsonResponse
    {
        $serviceDto = AttributeSaveServiceDTO::fromRequest($request);

        try {
            $attributeService = new AttributeSaveService($serviceDto, $this->attributeRepository, $this->termRepository);
            $model = $attributeService->save();
        } catch (BusinessException $exception) {
            return $this->response->unprocessableEntity($exception->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray(),'اطلاعات با موفقیت ذخیره شد');
    }

    public function update(int $attributeId, AttributeUpdateRequest $request): JsonResponse
    {
        $serviceDto = AttributeSaveServiceDTO::fromRequest($request);
        $serviceDto->setAttributeId($attributeId);

        try {
            $attributeService = new AttributeSaveService($serviceDto, $this->attributeRepository, $this->termRepository);
            $model = $attributeService->save();
        } catch (BusinessException $exception) {
            return $this->response->unprocessableEntity($exception->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray(),'اطلاعات با موفقیت ذخیره شد');
    }

    public function delete(int $attributeId): JsonResponse
    {
        $this->repository->delete($attributeId);

        return $this->response->success();
    }

    public function getAllAttributesForEntity($termId, AttributeForTermRequest $request): JsonResponse
    {
        $term = $this->termRepository->find($termId);
        $attributes = $this->attributeRepository
            ->getAllAttributesForCategory(
                $term,
                isEffectiveInPrice: (bool) $request->get('is_effective_in_price', true),
                isActive: (bool)$request->get('is_active', true),
                template: $request->get('template', AttributeTemplate::Attribute->value),
            );


        return $this->response->success($this->transformer->transformMany($attributes)->toArray());
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
