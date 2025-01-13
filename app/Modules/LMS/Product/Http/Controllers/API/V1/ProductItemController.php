<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Exceptions\BusinessException;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductItemSortService;
use App\Modules\LMS\Product\Services\UserProductService;
use App\Modules\LMS\Product\Validators\ProductItem\UpdateProductItemValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductItemController extends Controller
{
    private UserProductService $userProductService;
    public function __construct()
    {
        $this->userProductService = new UserProductService();
    }

    public function update(Request $request, ProductItem $productItem)
    {
        $updateProductItemValidator = UpdateProductItemValidator::fromRequest($request->all());
        if ($updateProductItemValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity('', $updateProductItemValidator->errors());
        }

        $productItem->title = $updateProductItemValidator->get('title');
        $productItem->description = $updateProductItemValidator->get('description');
        $productItem->is_demo = $updateProductItemValidator->get('is_demo');
        $productItem->save();

        return JsonResponse::success('جلسه با موفقیت به روز رسانی شد', [
            'product_item' => $productItem,
        ]);
    }

    public function delete(Request $request, ProductItem $productItem)
    {
        $confirmationText = $request->get('confirmation_text');

        if ($confirmationText !== 'imsure') {
            return JsonResponse::unprocessableEntity('تیک تاییده حذف را بزنید');
        }

        try {
            DB::beginTransaction();
            $productItem->remove();
            resolve(ProductItemSortService::class)->sort($productItem->product);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
//        Enrollment::updateMainItemsCount($productItem->product);

        return JsonResponse::success('جلسه حذف شد', [
            'stats' => resolve(ProductEditorController::class)->getAllItems($productItem->product)['stats']
        ]);
    }

    public function toggle(Request $request, ProductItem $productItem)
    {
        try {
            $productItem->togglePublish();
            resolve(ProductItemSortService::class)->sort($productItem->product);
        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity('در حال حاضر امکان تغییر وضعیت جلسه وجود ندارد');
        }

        return JsonResponse::success(sprintf("جلسه %s شد", $productItem->is_published ? "منتشر" : "پیش نویس"));
    }

    public function schedule(Request $request, ProductItem $productItem)
    {
        try {
            if (!$request->has('schedule_date')) {
                return JsonResponse::unprocessableEntity('تاریخ زمان بندی اجباری است');
            }

            $scheduledDate = $request->get('schedule_date');

            $productItem->scheduleFor($scheduledDate);
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success(sprintf("زمان بندی برای %s انجام شد", $productItem->persianScheduleDate()));
    }

    public function isLocked(Request $request, ProductItem $productItem)
    {
        $chapter = $productItem->parent()->first();
        $chapterEnrollment = $this->userProductService->getEnrollment($chapter, Auth::user());
        if ($chapterEnrollment) {
            return JsonResponse::success('', [
                'locked' => false,
            ]);
        }
        $enrollment = $this->userProductService->getEnrollment($productItem->product, Auth::user());
        if (!$enrollment) {
            return JsonResponse::forbidden('شما به این محصول دسترسی ندارید');
        }

        $productItemLockService = new ProductItemLockService($enrollment);

        return JsonResponse::success('', [
            'locked' => $productItemLockService->isLock($productItem),
        ]);
    }
}
