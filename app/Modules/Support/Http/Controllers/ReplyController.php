<?php

namespace Modules\Support\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Modules\Support\Entities\StoreRate;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Support\Entities\Casts\VoteUsersObject;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Modules\Support\Validators\ReplyValidator;
use Symfony\Component\HttpFoundation\Response;

class ReplyController
{
    public function reply(Request $request, Topic $topic)
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

        $fileData = json_decode($replyValidator->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, ' فایل ضمیمه پاسخ'.$topic->title);
        $reply = $topic->reply($replier, $replyValidator->get('content'), $attachment);

        return JsonResponse::success('پاسخ با موفقیت ثبت شد.', compact('reply'));
    }

    public function update(Request $request, Topic $topic, Reply $reply): JsonResponse
    {
        $replyValidator = ReplyValidator::validateOrFail($request->all());

        $fileData = json_decode($replyValidator->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData, ' فایل ضمیمه پاسخ'.$topic->title);
        if ($attachment) {
            $reply->attachments()->save($attachment);
        }
        $reply->content = $replyValidator->get('content');
        $reply->save();

        return JsonResponse::success('ذخیره شد. کمی صبر کنید ...');
    }

    public function delete(Topic $topic, Reply $reply): RedirectResponse
    {
        $reply->delete();

        return WebResponse::redirectSuccess('رپلای حذف شد.');
    }

    public function vote(Topic $topic, Reply $reply)
    {
        $user = UserService::user();
        StoreRate::rate($user, $reply);
        $html = WebResponse::appView(
            'module.support.topic.partials._single-votes',
            ['topic' => $topic, 'entity' => $reply]
        )->render();

        return response()->json($html);
    }

    public function verify(int $id)
    {
        $reply = Reply::query()->findOrFail($id);
        $user = UserService::user();

        if (! $reply->topic->creator->is($user)) {
            return ResponseFactory::json('فقط به پاسخ تاپیک های خودتان دسترسی دارید!', Response::HTTP_FORBIDDEN);
        }
        $reply->verify();

        return JsonResponse::success('عملیات با موفقیت انجام شد!');
    }
}
