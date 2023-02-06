<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use Core\Attachment\Entities\Attachment;
use Core\Attachment\Enums\AttachmentType;
use Core\Contracts\Exceptions\BusinessException;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Exceptions\Business\ProductItemApplicationException;
use Modules\LMS\Validators\Attachment\CreateOrUpdateAttachmentValidator;
use Modules\LMS\Validators\Attachment\UpdateAttachmentValidator;
use OpenApi\Annotations as OA;

class ProductItemAttachmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Get all product item's attachments",
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"id": 1, "title": "test", "stream_service": "kavimo", "stream_id": 1, "url":"https://7learn.com", "size": "12232", "duration": "12", "type": "1", "created_by":1 }}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function list(Request $request, ProductItem $productItem)
    {
        $attachments = $productItem->attachments()->get()->toArray();

        return JsonResponse::success('', $attachments);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Adds a new attachment",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="item_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="stream_service",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="stream_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="url",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="size",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="duration",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 example={"item_id": 1, "title": "test", "stream_service": "kavimo", "stream_id": 1, "url": "https://7learn.com", "size": 43242, "duration": 2133, "type": 1}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK"
     *     )
     * )
     */
    public function create(Request $request, ProductItem $productItem)
    {
        $createAttachmentValidator = CreateOrUpdateAttachmentValidator::fromRequest($request->all());
        if ($createAttachmentValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity('', $createAttachmentValidator->errors());
        }

        try {
            $productItem = ProductItem::with('product')->find($createAttachmentValidator->get('itemId'));
            if (!$productItem) {
                throw ProductItemApplicationException::couldNotFindProductItem();
            }

            $attachment = new Attachment([
                'title' => $createAttachmentValidator->get('title'),
                'stream_service' => $createAttachmentValidator->get('stream_service'),
                'stream_id' => $createAttachmentValidator->get('stream_id'),
                'url' => $createAttachmentValidator->get('uri'),
                'size' => $createAttachmentValidator->get('size'),
                'duration' => intval($createAttachmentValidator->get('duration')),
                'type' => AttachmentType::from($createAttachmentValidator->get('type')),
                'created_by' => UserService::userId(),
            ]);

            $productItem->addAttachment($attachment);
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('فایل ضمیمه با موفقیت ذخیره شد');
    }

    /**
     * @OA\Put(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Adds a new attachment",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="item_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="stream_service",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="stream_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="url",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="size",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="duration",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 example={"item_id": 1, "title": "test", "stream_service": "kavimo", "stream_id": 1, "url": "https://7learn.com", "size": 43242, "duration": 2133, "type": 1}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK"
     *     )
     * )
     */
    public function update(Request $request, ProductItem $productItem)
    {
        $updateAttachmentValidator = CreateOrUpdateAttachmentValidator::fromRequest($request->all());
        if ($updateAttachmentValidator->hasErrors()) {
            return JsonResponse::unprocessableEntity('', $updateAttachmentValidator->errors());
        }

        try {
            Attachment::find($updateAttachmentValidator->get('attachment_id'))->update([
                'title' => $updateAttachmentValidator->get('title'),
                'stream_service' => $updateAttachmentValidator->get('stream_service'),
                'stream_id' => $updateAttachmentValidator->get('stream_id'),
                'url' => $updateAttachmentValidator->get('uri'),
                'size' => $updateAttachmentValidator->get('size'),
                'duration' => intval($updateAttachmentValidator->get('duration')),
                'type' => AttachmentType::from($updateAttachmentValidator->get('type')),
            ]);

        } catch (BusinessException $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('فایل ضمیمه بروز شد');
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Delete attachment",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="attachment_id",
     *                     type="int"
     *                 ),
     *                 example={"attachment_id": 1}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "فایل ضمیمه با موفقیت حذف شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function delete(Request $request, ProductItem $productItem)
    {
        if (!$request->has('attachment_id')) {
            return JsonResponse::unprocessableEntity('آیدی فایل ضمیمیه اجباری است');
        }

        $attachmentId = $request->get('attachment_id');
        $productItem->removeAttachment($attachmentId);

        return JsonResponse::success('فایل ضمیمه با موفقیت حذف شد');
    }
}
