<?php

namespace App\Modules\Marketing\BannerPosition\Http\Controllers\API\V3\Admin;

use App\DTOs\SortOrderDTO;
use App\Helpers\MediaHelper;
use App\Http\Controllers\BaseAdminAPIController;

use App\Http\Requests\Api\Admin\BaseSortOrderRequest;
use App\Modules\Marketing\BannerPosition\Mappers\BannerSlideMapper;
use App\Modules\Marketing\BannerPosition\Repositories\BannerPositionSlidesRepository;
use App\Modules\Marketing\BannerPosition\Http\Transformers\V3\Admin\BannerPositionSlidesTransformer;
use App\Modules\Marketing\BannerPosition\Http\Requests\V3\Admin\BannerPositionSlidesStoreRequest;
use App\Modules\Marketing\BannerPosition\Http\Requests\V3\Admin\BannerPositionSlidesUpdateRequest;
use App\Services\SortOrder\SortOrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Prettus\Repository\Exceptions\RepositoryException;
use Prettus\Validator\Exceptions\ValidatorException;

class BannerPositionSlidesController extends BaseAdminAPIController
{
    public function __construct(
        BannerPositionSlidesRepository   $repository,
        BannerPositionSlidesTransformer  $transformer,
    )
    {
        parent::__construct($repository, $transformer);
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
     * @throws ValidatorException
     * @throws Exception
     */
    public function store(BannerPositionSlidesStoreRequest $request): JsonResponse
    {
        $data = BannerSlideMapper::requestMap($request);
        $model = $this->repository->create($data);

        MediaHelper::assignMedia(
            uniqueId: $request->get('unique_id'),
            model: $model
        );

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray(),
            message: 'بنر با موفقیت ایجاد شد'
        );
    }

    /**
     * @throws ValidatorException
     * @throws RepositoryException
     */
    public function update(int $id, BannerPositionSlidesUpdateRequest $request): JsonResponse
    {
        $bannerSlide = $this->repository->find($id);
        $data = BannerSlideMapper::requestMap($request, $bannerSlide);

        $model = $this->repository->update($data, $id);

        return $this->response->success(
            $this->transformer->transformOne($model)->toArray(),
            message: 'با موفقیت آپدیت شد'
        );
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success(message: "بنر با موفقیت حذف شد");
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */

    public function updateOrder(BaseSortOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        $slide = $this->repository->find($data['id']);

        $orderChanged = SortOrderService::adjustOrder(
            sortOrderDTO: new SortOrderDTO(
                item: $slide,
                newOrder: $data['newIndex'],
            ),
        );

        if ($orderChanged) {
            $isUpdated = $slide->update(['sort_order' => $data['newIndex']]);

            if ($isUpdated) return $this->response->success(message: 'ترتیب بنر با موفقیت به‌روزرسانی شد');
        }

        return $this->response->failed(message: 'خطا در به‌روزرسانی ترتیب بنر');
    }
}
