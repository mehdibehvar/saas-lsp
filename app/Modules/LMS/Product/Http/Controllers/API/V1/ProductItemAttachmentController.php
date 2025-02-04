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

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Modules\LMS\Product\DTOs\ProductItemAttachmentServiceDTO;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Http\Resources\AttachmentResourceCollection;
use App\Modules\LMS\Product\Services\ProductItemAttachmentService;
use App\Modules\LMS\Product\Validators\ProductItem\CreateOrUpdateAttachmentValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/** @deprecated */
class ProductItemAttachmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Get all product item's attachments",
     *     tags={"Product item attachment"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"id": 1, "title": "test", "stream_service": "kavimo", "stream_id": 1, "url":"https://7learn.com", "size": "12232", "duration": "12", "type": "1", "created_by":1 }}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function list(Request $request, ProductItem $productItem)
    {
        deprecated_log();
        $attachments = $productItem->attachments()->get();

        return JsonResponse::success('', AttachmentResourceCollection::collection($attachments));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product-item/{productItem:id}/attachments",
     *     summary="Adds a new attachment",
     *     tags={"Product item attachment"},
     *
     *     @OA\RequestBody(
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(
     *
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
     *
     *     @OA\Response(
     *         response=201,
     *         description="OK"
     *     )
     * )
     */
    public function createOrUpdate(Request $request, ProductItem $productItem)
    {
        deprecated_log();
        $createAttachmentValidator = CreateOrUpdateAttachmentValidator::fromRequest($request->all());
        if ($createAttachmentValidator->hasErrors() || $createAttachmentValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $createAttachmentValidator->errors());
        }

        $productItemAttachmentService = new ProductItemAttachmentService(
            ProductItemAttachmentServiceDTO::fromRequest($request, $productItem)
        );

        try {
            $attachment = $productItemAttachmentService->save();
        } catch (\Exception $exception) {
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
     *
     *     @OA\RequestBody(
     *
     *         @OA\MediaType(
     *             mediaType="application/json",
     *
     *             @OA\Schema(
     *
     *                 @OA\Property(
     *                     property="attachment_id",
     *                     type="int"
     *                 ),
     *                 example={"attachment_id": 1}
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Examples(example="result", value={"success": true, "message": "فایل ضمیمه با موفقیت حذف شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function delete(Request $request, ProductItem $productItem)
    {
        deprecated_log();
        if (!$request->has('attachment_id')) {
            return JsonResponse::unprocessableEntity('آیدی فایل ضمیمیه اجباری است');
        }

        $attachmentId = $request->get('attachment_id');

        try {
            $attachment = Attachment::query()->findOrFail($attachmentId);
            if ($attachment->isMainVideo()) {
                $productItem->togglePublish();
            }
            $productItem->attachments()->where('attachment_id', $attachmentId)->delete();
            $productItem->attachments()->detach([$attachmentId]);
        } catch (\Exception $exception) {
            return JsonResponse::error('خطایی رخ داده است');
        }

        return JsonResponse::success('فایل ضمیمه با موفقیت حذف شد');
    }
}
