<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\LMS\Product\Validators\ProductItem\UpdateProductItemValidator;

/**
 * @OA\Info(
 *     version="1.0",
 *     title="APIs"
 * )
 */
class ProductItemController extends Controller
{
    /**
     * @OA\Put(
     *     path="/api/v1/lms/product-item/{productItem:id}/update",
     *     summary="Update item",
     *     tags={"Product item"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="description",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="is_demo",
     *                     type="boolearn"
     *                 ),
     *                 example={"title": "test", "description": "a test description", "is_demo": false}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "جلسه با موفقیت به روز رسانی شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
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

    /**
     * @OA\Delete(
     *     path="/api/v1/lms/product-item/{productItem:id}/delete",
     *     summary="Delete item",
     *     tags={"Product item"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="confirmation_text",
     *                     type="string"
     *                 ),
     *                 example={"confirmation_text": "imsure"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "جلسه حذف شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function delete(Request $request, ProductItem $productItem)
    {
        $confirmationText = $request->get('confirmation_text');

        if ($confirmationText !== 'imsure') {
            return JsonResponse::unprocessableEntity('تیک تاییده حذف را بزنید');
        }

        $productItem->remove();
//        Enrollment::updateMainItemsCount($productItem->product);

        return JsonResponse::success('جلسه حذف شد', [
            'stats' => (new ProductEditorController())->getAllItems($productItem->product)['stats']
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/v1/lms/product-item/{productItem:id}/toggle",
     *     summary="Toggle the publish status",
     *     tags={"Product item"},
     *     @OA\Response(
     *         response=200,
     *         description="OK"
     *     )
     * )
     */
    public function toggle(Request $request, ProductItem $productItem)
    {
        try {
            $productItem->togglePublish();
        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity('در حال حاضر امکان تغییر وضعیت جلسه وجود ندارد');
        }

        return JsonResponse::success(sprintf("جلسه %s شد", $productItem->is_published ? "منتشر" : "پیش نویس"));
    }

    /**
     * @OA\Put(
     *     path="/api/v1/lms/product-item/{productItem:id}/schedule",
     *     summary="Schedule item",
     *     tags={"Product item"},
     *     @OA\Response(
     *         response=200,
     *         description="OK"
     *     )
     * )
     */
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
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $productItem->product_id);
        if (!$enrollment) {
            return JsonResponse::forbidden('شما به این محصول دسترسی ندارید');
        }
        $productItemLockService = new ProductItemLockService();

        $chapter = $productItem->parent()->first();
        if (!$chapter) {
            return JsonResponse::success('', [
                'locked' => true,
            ]);
        }

        $chapterEnrollment = ChapterEnrollment::findByUserAndChapter(UserService::userId(), $chapter->id);
        if ($chapterEnrollment) {
            return JsonResponse::success('', [
                'locked' => false,
            ]);
        }

        $chapterFirstChild = $chapter->firstItemOfChapter();
        $isFistItemOfChapterLocked = $productItemLockService->isLock($enrollment, $chapterFirstChild);
        $isLocked = $productItemLockService->isLock($enrollment, $productItem);

        return JsonResponse::success('', [
            'locked' => ($isLocked and $isFistItemOfChapterLocked),
        ]);
    }
}
