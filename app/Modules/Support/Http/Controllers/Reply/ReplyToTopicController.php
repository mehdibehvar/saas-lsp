<?php

namespace Modules\Support\Http\Controllers\Reply;

use App\Core\User\Facades\UserService;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ReplyToTopicController
{
    public function reply(Request $request, $topicId): JsonResponse
    {
        $topic = Topic::query()->findOrFail($topicId);
        $content = $request->request->get('content');
        if (mb_strlen($content) < 10) {
            return ResponseFactory::json('پاسخ ارسالی باید حداقل ۱۰ حرف باشد', Response::HTTP_FORBIDDEN);
        }

        $replier = UserService::user();
        $attachment = Attachment::new($request->get('attachment'), 'فایل ضمیمه', $replier->id);
        $reply = $topic->reply($replier, $content, $attachment);
        $reply->save();

        return ResponseFactory::json('پاسخ با موفقیت ثبت شد.', Response::HTTP_OK, compact('reply'));
    }

    public function edit(Request $request, int $reply_id): JsonResponse
    {
        $reply = Reply::query()->find($reply_id);
        $user = UserService::user();

        if (! $reply->canEditBy($user)) {
            return ResponseFactory::json('اجازه ویرایش این محتوا را ندارید', Response::HTTP_FORBIDDEN);
        }

        $content = $request->get('content');
        if (mb_strlen(strip_tags($content)) < 10) {
            return ResponseFactory::json('پاسخ ارسالی باید حداقل ۱۰ حرف باشد', Response::HTTP_FORBIDDEN);
        }

        $reply->content = $content;
        $reply->save();

        return ResponseFactory::json('ذخیره شد. کمی صبر کنید ...');
    }

    public function deleteReply($id, $replyId): RedirectResponse
    {
        $user = UserService::user();
        $topic = Topic::query()->find($id);

        if (! $topic) {
            return redirect()->route('support.all')
                ->withErrors('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است.');
        }

        $reply = Reply::query()
            ->where('topic_id', '=', $topic->getKey())
            ->find($replyId);

        if (! $reply) {
            return $this->topicNotFound();
        }

        if (! $this->canManage($user)) {
            abort(403);
        }

        $reply->delete();

        return back()->with('success', 'رپلای حذف شد.');
    }
}
