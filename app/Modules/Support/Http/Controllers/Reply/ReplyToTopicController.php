<?php

namespace Modules\Support\Http\Controllers\Reply;

use App\Utilities\ResponseFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Core\Entities\Attachment;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Services\User\UserService;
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
            //FlashMessage::warning('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
            //return ResponseFactory::redirect('/app/support');

            return redirect()->route('support.all')
                ->withErrors('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است.');
        }

        $reply = Reply::query()
            ->where('topic_id', '=', $topic->getKey())
            ->find($replyId);

        if (! $reply) {
            //FlashMessage::warning('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
            //return ResponseFactory::redirect('/app/support');

            return $this->topicNotFound();
        }

        // $user->is('administrator','support_manager','super_mentor') && isset($_GET['delete']) && $_GET['delete'] == $id
        if (! $this->canManage($user)) {
            abort(403);
        }

        $reply->delete();
        //FlashMessage::warning("رپلای حذف شد.");
        //return ResponseFactory::redirect(Url::get_current_url(1));

        return back()->with('success', 'رپلای حذف شد.');
    }
}
