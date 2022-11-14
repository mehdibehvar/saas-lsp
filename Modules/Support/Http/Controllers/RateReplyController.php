<?php

namespace Modules\Support\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Support\Entities\Casts\Rate;
use Modules\Support\Entities\Reply;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\JsonResponse;

// TODO: Find App\Core\Http\Request class.
// TODO: Find App\Core\Http\ResponseFactory class.

class RateReplyController
{
    public function execute(Request $request, $id): JsonResponse
    {
        /**
         * @var Reply $reply
         */
        $reply = Reply::query()->findOrFail($id);
        $value = $request->get('value');
        //$rater = current_user();
        $rater = UserService::user();

        $rate = new Rate($value);
        $reply->rate($rater, $rate)->save();

        /*return ResponseFactory::json([
            'success' => true,
            'message' => 'با موفقیت ثبت شد'
        ]);*/
        return response()->json(['success' => true, 'message' => 'با موفقیت ثبت شد']);
    }
}
