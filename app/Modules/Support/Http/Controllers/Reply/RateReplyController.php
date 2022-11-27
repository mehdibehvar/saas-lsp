<?php

namespace Modules\Support\Http\Controllers\Reply;

use App\Utilities\ResponseFactory;
use Illuminate\Http\Request;
use Modules\Support\Entities\Casts\Rate;
use Modules\Support\Entities\Reply;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\JsonResponse;

// TODO: Find App\Core\Http\Request class.

class RateReplyController
{
    public function rate(Request $request, $id): JsonResponse
    {
        $reply = Reply::query()->findOrFail($id);
        $value = $request->get('value');
        //$rater = current_user();
        $rater = UserService::user();

        $rate = new Rate($value);
        $reply->rate($rater, $rate)->save();

        return ResponseFactory::json('با موفقیت ثبت شد');
    }
}
