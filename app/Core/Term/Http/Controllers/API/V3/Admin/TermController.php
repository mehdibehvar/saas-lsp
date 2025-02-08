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

namespace App\Core\Term\Http\Controllers\API\V3\Admin;

use App\Core\Term\Http\Requests\V3\Admin\TermDeleteRequest;
use App\Core\Term\Http\Requests\V3\Admin\TermStoreRequest;
use App\Core\Term\Http\Requests\V3\Admin\TermUpdateRequest;
use App\Core\Term\Http\Transformers\V3\Admin\TermTransformer;
use App\Core\Term\Repositories\TermRepository;
use App\Core\Term\Services\Contracts\TermService;
use App\Http\Controllers\BaseAdminAPIController;
use Illuminate\Http\JsonResponse;

/**
 * Term Controller for managing term operations in API V3.
 *
 * This controller handles CRUD operations for terms including categories and tags
 * with support for soft deletes and unique constraint handling.
 *
 * @author Behnam Moradi
 */
class TermController extends BaseAdminAPIController
{
    private TermService $termService;

    /**
     * TermController constructor.
     *
     * @param TermService $termService The term service implementation
     *
     * @author Behnam Moradi
     */
    public function __construct(TermService $termService)
    {
        parent::__construct(resolve(TermRepository::class), resolve(TermTransformer::class));
        $this->termService = $termService;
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

    /**
     * Store a newly created term in storage.
     *
     * @param TermStoreRequest $request The validated request
     *
     * @return JsonResponse Response with the created term data
     *
     * @author Behnam Moradi
     */
    public function store(TermStoreRequest $request): JsonResponse
    {
        $model = $this->termService->create($request->validated());

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray(),
            trans('term::success-messages.created', [
                'name' => $model->name_fa,
            ])
        );
    }

    /**
     * Update the specified term in storage.
     *
     * @param int               $id      The ID of the term to update
     * @param TermUpdateRequest $request The validated request
     *
     * @return JsonResponse Response with the updated term data
     *
     * @author Behnam Moradi
     */
    public function update(int $id, TermUpdateRequest $request): JsonResponse
    {
        $term = $this->repository->findOrFail($id);

        $model = $this->termService->update($term, $request->validated());

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray(),
            trans('term::success-messages.updated', [
                'name' => $model->name_fa,
            ])
        );
    }

    /**
     * Remove the specified term from storage.
     *
     * @param int               $id      The ID of the term to delete
     * @param TermDeleteRequest $request The validated request
     *
     * @return JsonResponse Response indicating success
     *
     * @author Behnam Moradi
     */
    public function delete(int $id, TermDeleteRequest $request): JsonResponse
    {
        $term = $this->repository->findOrFail($id);
        $name = $term->name_fa;

        $this->termService->delete($term, true === $request->get('deleteChildren'));

        return $this->response->success(
            [],
            trans('term::success-messages.deleted', [
                'name' => $name,
            ])
        );
    }
}
