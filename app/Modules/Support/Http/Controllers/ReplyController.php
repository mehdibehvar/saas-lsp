<?php

namespace App\Modules\Support\Http\Controllers;

use App\Core\General\Services\Like\Events\ReplyDisliked;
use App\Core\General\Services\Like\Events\ReplyLiked;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use App\Modules\Support\Events\ReplyDeleted;
use Illuminate\Http\Request;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Validators\ReplyValidator;

class ReplyController
{
    public function reply(Request $request, Topic $topic)
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

        $fileData = json_decode($replyValidator->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData,'پاسخ به تاپیک');
        $reply = $topic->reply($replier, $replyValidator->get('content'), $attachment);

        return JsonResponse::success('پاسخ با موفقیت ثبت شد.', compact('reply'));
    }

    public function update(Request $request, Topic $topic, Reply $reply)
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

    public function delete(Topic $topic, Reply $reply)
    {
        $reply->delete();

        event(new ReplyDeleted($reply));

        return JsonResponse::success('پاسخ حذف شد.');
    }

    public function like(Topic $topic, Reply $reply)
    {
        $user = UserService::user();
        $isLiked = StoreLike::store($user, $reply);
        $html = WebResponse::view(
            'AppComponent::like',
            ['entity' => $reply, 'route' => route('support.topic.reply.like', ['reply' => $reply->id, 'topic' => $topic->id])]
        )->render();

        $isLiked ? event(new ReplyLiked($reply, $user)) : event(new ReplyDisliked($reply, $user));

        return JsonResponse::success('', ['html' => $html]);
    }

    public function verify(Topic $topic, Reply $reply)
    {
        $user = UserService::user();
        $reply->verify();

        return JsonResponse::success('پاسخ تایید شد.');
    }
}
