<?php

namespace Modules\LMS\Http\Controllers\Front;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NoteController extends Controller
{
    public function store(Request $request, string $slug, int $item_id):Response
    {
        try {
            $product = Product::whereSlug($slug)->get();
            if (!$product)
                throw CouldNotFindProduct::withSlug($slug);

            if(!Enrollment::exists(AuthService::user_id(),$product->id))
                throw CouldNotAccessProductItem::causeOfNoEnrollment();

            $product_item = ProductItem::find($item_id);
            if (!$product_item)
                throw CouldNotFindProductItem::withId($item_id);

            $note = new Note([
                'user_id' => AuthService::user_id(),
                'item_id' => $item_id,
                'second' => 0,
                'note' => $request->request->get('note')
            ]);
            $note->save();
            return ResponseFactory::json([
                'success' => true,
                'message' => 'یادداشت با موفقیت ثبت شد'
            ]);
        } catch (\Exception $exception) {
            return ResponseFactory::json([
                'success' => false,
                'message' => 'در حال حاضر امکان ثبت یادداشت برای این ویدیو امکان پذیر نمی باشد',
                'en_message' => $exception->getMessage()
            ], 500);
        }
    }

    public function remove(Request $request)
    {
        $user_id = AuthService::user_id();
        $note = Note::whereUserId($user_id)->whereId(intval($request->request->get('note_id')));

        if(!Enrollment::exists($user_id,$note->product->id))
            throw CouldNotAccessProductItem::causeOfNoEnrollment();

        if (!$note) {
            return ResponseFactory::json(['success' => false, 'message' => 'امکان حذف کردن این یادداشت جزوه وجود ندارد']);
        }
        $note->delete();
        return ResponseFactory::json(['success' => true, 'message' => 'یادداشت با موفقیت حذف شد']);
    }
}
