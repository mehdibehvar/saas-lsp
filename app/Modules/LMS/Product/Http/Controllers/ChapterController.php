<?php

namespace App\Modules\LMS\Product\Http\Controllers;


use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Exceptions\Business\SubscriptionApplicationException;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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
                throw SubscriptionApplicationException::userDoesNotHaveAccessToProduct();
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
