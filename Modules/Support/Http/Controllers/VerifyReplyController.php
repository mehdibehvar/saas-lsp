<?php

namespace Modules\Support\Http\Controllers;

use Modules\Support\Entities\Reply;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\JsonResponse;

// TODO: Find App\Core\Http\Request class.
// TODO: Find App\Core\Http\ResponseFactory class.

class VerifyReplyController
{
    public function execute(int $id): JsonResponse
    {
        /**
         * @var Reply $reply
         */
        $reply = Reply::query()->findOrFail($id);
        $user = UserService::user();

        if (! $reply->topic->creator->is($user)) {
            //return ResponseFactory::json(['success' => false, 'message' => 'فقط به پاسخ تاپیک های خودتان دسترسی دارید!']);
            return response()->json(['success' => false, 'message' => 'فقط به پاسخ تاپیک های خودتان دسترسی دارید!']);
        }
        $reply->verify()->save();

        //return ResponseFactory::json(['success' => true, 'message' => 'عملیات با موفقیت انجام شد!',]);
        return response()->json(['success' => true, 'message' => 'عملیات با موفقیت انجام شد!',]);
    }
}
