<?php

namespace App\Modules\LMS\Http\Controllers\API\V1;

use App\Modules\LMS\Entities\UserItem\UserItem;
use App\Modules\LMS\Entities\Product\ProductItem;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UserItemController extends Controller
{
    public function logVisit(Request $request)
    {
        $productItem = ProductItem::findOrFail($request->request->get('item_id'));
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;

        $userItem = UserItem::findByItemAndUser(current_user()->ID, $productItemId);
        if ($userItem instanceof UserItem)
            $userItem->incrementVisitCount()->save();
        return ResponseFactory::ajax($userItem->id);
    }

    public function logStart(Request $request)
    {
        $productItem = ProductItem::findOrFail($request->request->get('item_id'));
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;

        $userItem = UserItem::findByItemAndUser(current_user()->ID, $productItemId);

        if ($userItem instanceof UserItem)
            $userItem->markAsStarted()->save();

        return ResponseFactory::ajax($userItem->id);
    }

    public function logComplete(Request $request)
    {
        $productItem = ProductItem::findOrFail($request->request->get('item_id'));
        $productItemId = is_null($productItem->root_item) ? $productItem->getKey() : $productItem->root_item;

        $userItem = UserItem::findByItemAndUser(current_user()->ID, $productItemId);

        if ($userItem instanceof UserItem)
            $userItem->markAsCompleted()->save();

        return ResponseFactory::ajax($userItem->id);
    }
}
