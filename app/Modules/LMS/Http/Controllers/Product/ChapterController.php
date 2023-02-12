<?php

namespace App\Modules\LMS\Http\Controllers\Product;

use App\Core\User\Facades\UserService;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Modules\LMS\Entities\Product\ProductItem;
use App\Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Exceptions\Business\ProductItemApplicationException;

class ChapterController extends Controller
{
    public function screen(Request $request, ProductItem $chapter)
    {
        $user = UserService::user();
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

        return WebResponse::appView('app.product.screen.chapter.index', compact('items', 'chapter', 'currentItem', 'user'));
    }
}
