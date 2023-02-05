<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use Core\Attachment\Entities\Attachment;
use Core\Attachment\Enums\AttachmentType;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Exceptions\Business\ProductItemApplicationException;
use Modules\LMS\Validators\Attachment\CreateAttachmentValidator;

class ProductItemAttachmentController extends Controller
{
    public function list(Request $request)
    {

    }

    public function create(Request $request)
    {
        $createAttachmentValidator = CreateAttachmentValidator::fromRequest($request->all());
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
                'item_spot_id' => $createAttachmentValidator->get('item_spot_id'),
                'item_kavimo_id' => $createAttachmentValidator->get('item_kavimo_id'),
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

        return JsonResponse::success('فایل ضمیمه با موفقیت ذخیره شد');
    }

    public function update(Request $request)
    {

    }

    public function delete(Request $request, ProductItem $productItem)
    {
        if(!$request->has('attachmentId')){
            return JsonResponse::unprocessableEntity('آیدی فایل ضمیمیه اجباری است');
        }

        $attachmentId = $request->get('attachmentId');
        $productItem->removeAttachment($attachmentId);

        return JsonResponse::success('فایل ضمیمه با موفقیت حذف شد');
    }
}
