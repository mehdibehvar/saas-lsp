<?php

namespace App\Modules\LMS\Product\Http\Controllers;


use App\Core\Attachment\Enums\AttachmentType;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductItemController extends Controller
{
    public function remove(Request $request)
    {
        $productItemId = $request->request->get('item_id');

        $product_item = ProductItem::find($productItemId);

        $confirmation_text = $request->request->get('confirmation_text');

        if ($confirmation_text !== 'imsure')
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json(['success' => false,'message' => 'تیک تاییده حذف را بزنید'],403);

        if (!intval($productItemId))
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json(['success' => false,'message' => 'جلسه معتبر نیست'],403);

        ProductItem::find($productItemId)->remove();
        Subscription::updateMainItemsCount($product_item->product);

        return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([ 'success' => true, 'message' => 'جلسه حذف شد' ]);
    }

    public function editProductItem(Request $request, $id)
    {
        $product_item = ProductItem::find($id);

        if (!$product_item) {
            \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'جلسه مورد نظر معتبر نمی باشد'
            ], 404);
        }
        $product_item_data = (object)[
            'id' => $product_item->id,
            'title' => $product_item->title,
            'type' => $product_item->type->key(),
            'type_str' => $product_item->type_str,
            'description' => $product_item->description,
            'is_demo' => (bool)$product_item->is_demo
        ];
        return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::view('app.product.editor.partials.modal-edit-item', ['item' => $product_item_data]);
    }

    public function updateProductItem(Request $request)
    {
        $product_item = ProductItem::find($request->request->get('item_id'));
        if (!$product_item) {
            \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'جلسه معتبر نمی باشد'
            ], 404);
        }

        $update_product_item = \App\Modules\LMS\Http\Controllers\Product\UpdateProductItemDto::fromRequest($request);
        $errors = $update_product_item->validate();
        if(count($errors) > 0)
        {
            return  \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json(['success' => false,'errors' => $errors],422);
        }
        $product_item->title = \App\Modules\LMS\Http\Controllers\Product\sanitize_text_field($update_product_item->title);
        $product_item->description = $update_product_item->description;
        $product_item->is_demo = $update_product_item->is_demo;
        $product_item->save();
        return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
            'success' => true,
            'message' => 'جلسه با موفقیت به روز رسانی شد'
        ]);
    }

    public function attachmentForm(Request $request, $id)
    {
        $product_item = ProductItem::with('attachments')->find($id);
        if (!$product_item) {
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'جلسه معتبر نمی باشد'
            ], 404);
        }

        $user_token = \App\Modules\LMS\Http\Controllers\Product\UserToken::generate(\App\Modules\LMS\Http\Controllers\Product\AuthService::user_id(),['role' => 'teacher']);
        return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::view('app.product.editor.partials.modal-attachments', compact('product_item','user_token'));
    }

    public function addAttachment(Request $request)
    {
        try {
            $product_item = ProductItem::with('product')->find($request->request->get('itemId'));
            if (!$product_item) {
                throw \App\Modules\LMS\Http\Controllers\Product\CouldNotFindProductItem::withId($request->request->get('itemId'));
            }

            $attachment = new \App\Modules\LMS\Http\Controllers\Product\Attachment([
                'title' => $request->request->get('title'),
                'item_spot_id' => $request->request->get('item_spot_id'),
                'item_kavimo_id' => $request->request->get('item_kavimo_id'),
                'url'   => $request->request->get('uri'),
                'size' => $request->request->get('size'),
                'duration' => intval( $request->request->get('duration')),
                'type' => AttachmentType::from_string($request->request->get('type')),
                'created_by' => \App\Modules\LMS\Http\Controllers\Product\AuthService::user_id()
            ]);
            $product_item->addAttachment($attachment);
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => true,
                'message' => 'فایل ضمیمه با موفقیت ذخیره شد',
            ], 200);

        } catch (\App\Modules\LMS\Http\Controllers\Product\Exception $exception) {
            \App\Modules\LMS\Http\Controllers\Product\capture_exception($exception);
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'در حال حاضر امکان ذخیره فایل ضمیمه وجود ندارد',
            ], 500);
        }
    }

    public function removeAttachment(Request $request)
    {
        $productItemId = $request->request->get('productItemId');
        $product_item = ProductItem::find($productItemId);
        if (!$product_item) {
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'جلسه معتبر نمی باشد',
            ]);
        }

        $attachmentId = $request->request->get('attachmentId');
        $product_item->removeAttachment($attachmentId);
        return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
            'success' => true,
            'message' => 'فایل ضمیمه با موفقیت حذف شد'
        ]);
    }

    public function toggle(Request $request)
    {
        try {
            $product_item_id = $request->request->get('productItemId');
            $product_item = ProductItem::find($product_item_id);
            if(!$product_item)
            {
                throw \App\Modules\LMS\Http\Controllers\Product\CouldNotFindProductItem::withId($product_item_id);
            }


            $product_item->togglePublish();
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => true,
                'message' => sprintf("جلسه %s شد",$product_item->is_published ? "منتشر":"پیش نویس")
            ]);
        }catch (\App\Modules\LMS\Http\Controllers\Product\ProductItemException $exception)
        {
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => $exception->getMessage(),
            ],409);
        }catch (\App\Modules\LMS\Http\Controllers\Product\Exception $exception)
        {
            \App\Modules\LMS\Http\Controllers\Product\capture_exception($exception);
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => false,
                'message' => 'در حال حاضر امکان تغییر وضعیت جلسه وجود ندارد',
            ],500);
        }

    }

    public function schedule(Request $request)
    {
        try {
            $product_item_id = $request->request->get('item');
            $scheduled_date = $request->request->get('schedule_date');
            $product_item = ProductItem::find($product_item_id);
            if(!$product_item)
            {
                throw \App\Modules\LMS\Http\Controllers\Product\CouldNotFindProductItem::withId($product_item_id);
            }

            $product_item->scheduleFor($scheduled_date);
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => true,
                'message' => sprintf("زمان بندی برای %s انجام شد",$product_item->present()->persian_schedule_date())
            ]);
        }catch (\App\Modules\LMS\Http\Controllers\Product\Exception $exception)
        {
            \App\Modules\LMS\Http\Controllers\Product\capture_exception($exception);
            return \App\Modules\LMS\Http\Controllers\Product\ResponseFactory::json([
                'success' => true,
                'message' => $exception->getMessage(),
                'message_en' => $exception->getMessage(),
            ],500);
        }

    }
}
