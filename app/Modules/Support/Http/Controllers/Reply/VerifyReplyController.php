<?php

namespace Modules\Support\Http\Controllers\Reply;

use App\Core\User\Facades\UserService;
use App\Utilities\ResponseFactory;
use Modules\Support\Entities\Reply;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VerifyReplyController
{
    public function verify(int $id): JsonResponse
    {
        $reply = Reply::query()->findOrFail($id);
        $user = UserService::user();

        if (! $reply->topic->creator->is($user)) {
            return ResponseFactory::json('فقط به پاسخ تاپیک های خودتان دسترسی دارید!', Response::HTTP_FORBIDDEN);
        }
        $reply->verify()->save();

        dd('عملیات با موفقیت انجام شد!');
        //return ResponseFactory::json('عملیات با موفقیت انجام شد!');
    }
}
