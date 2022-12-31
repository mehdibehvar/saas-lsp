<?php

namespace Modules\Support\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Support\Entities\Casts\Rate;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Modules\Support\Validators\ReplyValidator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ReplyController
{
    public function reply(Request $request, $topicId): JsonResponse
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

        $topic = Topic::query()->findOrFail($topicId);
        $attachment = Attachment::createOrUpdate($replyValidator->get('attachment'), 'فایل ضمیمه پاسخ');
        $reply = $topic->reply($replier, $replyValidator->get('content'), $attachment);

        return ResponseFactory::json('پاسخ با موفقیت ثبت شد.', Response::HTTP_OK, compact('reply'));
    }

    public function update(Request $request, $id): JsonResponse
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

        $reply = Reply::query()->find($id);
        $attachment = Attachment::createOrUpdate($replyValidator->get('attachment'), 'فایل ضمیمه پاسخ');
        if ($attachment) {
            $reply->attachments()->save($attachment);
        }
        $reply->content = $replyValidator->get('content');
        $reply->save();

        return ResponseFactory::json('ذخیره شد. کمی صبر کنید ...');
    }

    public function delete($id, $replyId): RedirectResponse
    {
        // TODO: authorize
        $topic = Topic::query()->find($id);
        if (! $topic) {
            return ResponseFactory::json('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است.', Response::HTTP_NOT_FOUND);
        }

        $reply = Reply::query()
            ->where('topic_id', '=', $topic->getKey())
            ->find($replyId);
        if (! $reply) {
            return ResponseFactory::json('پاسخ مورد نظر پیدا نشد!', Response::HTTP_NOT_FOUND);
        }

        $reply->delete();

        return back()->with('success', 'رپلای حذف شد.');
    }

    public function rate(Request $request, $id): JsonResponse
    {
        $reply = Reply::query()->findOrFail($id);
        //$rater = current_user();
        $rater = UserService::user();

        $rate = new Rate($request->get('value'));
        $reply->rate($rater, $rate);

        return ResponseFactory::json('با موفقیت ثبت شد');
    }

    public function verify(int $id): JsonResponse
    {
        $reply = Reply::query()->findOrFail($id);
        $user = UserService::user();

        if (! $reply->topic->creator->is($user)) {
            return ResponseFactory::json('فقط به پاسخ تاپیک های خودتان دسترسی دارید!', Response::HTTP_FORBIDDEN);
        }
        $reply->verify();

        dd('عملیات با موفقیت انجام شد!');
    }
}
