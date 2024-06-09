<?php

namespace App\Modules\LMS\Product\Http\Controllers;


use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class ChapterController extends Controller
{
    public function screen(Request $request, ProductItem $chapter)
    {
        $user = Auth::user();
        $items = $chapter->items->sortBy('order');
        $productItemId = $request->get('product_item_id');

        try {
            $currentItem = !is_null($productItemId) ? $items->first() : ProductItem::find($productItemId);

            if ($currentItem->parent_id != $chapter->id) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            if (!$currentItem) {
                throw ProductItemApplicationException::couldNotFindProductItem();
            }

        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return WebResponse::view('app.product.screen.chapter.index', compact('items', 'chapter', 'currentItem', 'user'));
    }
}
