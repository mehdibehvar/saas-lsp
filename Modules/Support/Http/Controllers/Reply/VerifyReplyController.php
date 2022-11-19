<?php

namespace Modules\Support\Http\Controllers\Reply;

use Modules\Support\Entities\Reply;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\JsonResponse;

// TODO: Find App\Core\Http\Request class.
// TODO: Find App\Core\Http\ResponseFactory class.

class VerifyReplyController
{
    public function verify(int $id): JsonResponse
    {
        $reply = Reply::query()->findOrFail($id);
        $user = UserService::user();

        if (! $reply->topic->creator->is($user)) {
            //return ResponseFactory::json(['success' => false, 'message' => 'فقط به پاسخ تاپیک های خودتان دسترسی دارید!']);
            return response()->json(['success' => false, 'message' => 'فقط به پاسخ تاپیک های خودتان دسترسی دارید!']);
        }
        $reply->verify()->save();

        return ResponseFactory::json('عملیات با موفقیت انجام شد!');
    }
}
