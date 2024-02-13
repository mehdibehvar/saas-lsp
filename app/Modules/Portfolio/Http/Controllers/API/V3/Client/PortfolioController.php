<?php

namespace App\Modules\Portfolio\Http\Controllers\API\V3\Client;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\Term\Repositories\TermRepository;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\Portfolio\DTOs\PortfolioServiceDTO;
use App\Modules\Portfolio\Repositories\PortfolioRepository;
use App\Modules\Portfolio\Http\Transformers\V3\Client\PortfolioTransformer;
use App\Modules\Portfolio\Http\Requests\V3\Client\PortfolioStoreRequest;
use App\Modules\Portfolio\Http\Requests\V3\Client\PortfolioUpdateRequest;
use App\Modules\Portfolio\Services\PortfolioService;
use Illuminate\Http\JsonResponse;

class PortfolioController extends BaseClientAPIController
{
    public function __construct(private PortfolioRepository $portfolioRepository, private PortfolioTransformer $portfolioTransformer, private TermRepository $termRepository)
    {
        parent::__construct($this->portfolioRepository, $this->portfolioTransformer);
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

    public function store(PortfolioStoreRequest $request): JsonResponse
    {
        $portfolioServiceDTO = PortfolioServiceDTO::fromRequest($request);

        try {
            $portfolioService = new PortfolioService($portfolioServiceDTO, $this->portfolioRepository, $this->termRepository);
            $model = $portfolioService->save();
        }catch (BusinessException $businessException){
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, PortfolioUpdateRequest $request): JsonResponse
    {
        $portfolioServiceDTO = PortfolioServiceDTO::fromRequest($request);
        $portfolioServiceDTO->setPortfolioId($id);

        try {
            $portfolioService = new PortfolioService($portfolioServiceDTO, $this->portfolioRepository, $this->termRepository);
            $model = $portfolioService->save();
        }catch (BusinessException $businessException){
            return $this->response->unprocessableEntity($businessException->getMessage());
        }

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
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
