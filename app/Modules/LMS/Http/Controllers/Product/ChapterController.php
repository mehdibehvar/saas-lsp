<?php

namespace Modules\LMS\Http\Controllers\Product;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Http\Controllers\Front\AuthService;
use Modules\LMS\Http\Controllers\Front\CouldNotAccessProductItem;
use Modules\LMS\Http\Controllers\Front\CouldNotFindProductItem;
use Modules\LMS\Http\Controllers\Front\ProductItem;
use Modules\LMS\Http\Controllers\Front\ResponseFactory;

class ChapterController extends Controller
{
    public function screen(Request $request, string $chapter_id, $item_id = null)
    {
        $user = AuthService::user();

        $chapter = ProductItem::find($chapter_id);
        $items = $chapter->items->sortBy('order');
        if(is_null($item_id)){
            $current_item = $items->first();
        }else{
            $current_item = ProductItem::find($item_id);
        }

        if($current_item->parent_id != $chapter_id)
            throw CouldNotAccessProductItem::causeOfNoEnrollment();


        if(!$current_item)
            throw CouldNotFindProductItem::withId($item_id);

        return ResponseFactory::view('app.product.screen.chapter.index',compact('items', 'chapter','current_item','user'));
    }
}
