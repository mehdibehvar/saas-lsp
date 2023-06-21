<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Core\User\Facades\UserService;
use Illuminate\Support\Facades\Storage;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\LMS\Product\Validators\ProductItem\CreateOrUpdateAttachmentValidator;

class ProductItemAttachmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Get all product item's attachments",
     *     tags={"Product item attachment"},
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
     *     tags={"Product item attachment"},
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
    public function createOrUpdate(Request $request, ProductItem $productItem)
    {
        $createAttachmentValidator = CreateOrUpdateAttachmentValidator::fromRequest($request->all());
        if ($createAttachmentValidator->hasErrors() or $createAttachmentValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $createAttachmentValidator->errors());
        }

        try {
            if ($createAttachmentValidator->get('attachment_id')) {
                $attachment = Attachment::find($createAttachmentValidator->get('attachment_id'));
                $fileData = json_decode($createAttachmentValidator->get('file'), true);
                if ($fileData['extension'] == 'mp4') {
                    $fileData['type'] = 'main_video';
                }
                $attachment = Attachment::createOrUpdate($fileData, $createAttachmentValidator->get('title'), $attachment);
            } else {
                $fileData = json_decode($createAttachmentValidator->get('file'), true);
                if ($fileData['extension'] == 'mp4') {
                    $fileData['type'] = 'main_video';
                }
                $attachment = Attachment::createOrUpdate($fileData, $createAttachmentValidator->get('title'));
                $productItem->addAttachment($attachment);
            }
        } catch (Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('فایل ضمیمه با موفقیت ذخیره شد', [
            'attachment' => $attachment,
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Delete attachment",
     *     tags={"Product item attachment"},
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
