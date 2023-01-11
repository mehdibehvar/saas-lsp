<?php

namespace Modules\OKB\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\Like\StoreLike;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use Modules\OKB\Entities\OKBReply;
use Modules\Support\Entities\Casts\VoteUsersObject;
use Modules\Support\Entities\Reply;
use Modules\OKB\Entities\OKBTopic;
use Modules\Support\Validators\ReplyValidator;

class OKBReplyController
{
    public function reply(Request $request, OKBTopic $topic)
    {
        // TODO: authorize
        $replyValidator = ReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

        $fileData = json_decode($replyValidator->get('attachment'), true);
        $attachment = Attachment::createOrUpdate($fileData,'پاسخ به تاپیک');
        $reply = $topic->reply($replier, $replyValidator->get('content'), $attachment);

        return JsonResponse::success('پاسخ با موفقیت ثبت شد.', compact('reply'));
    }

    public function update(Request $request, OKBTopic $topic, OKBReply $reply)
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

    public function delete(OKBTopic $topic, OKBReply $reply)
    {
        $reply->delete();

        return JsonResponse::success('پاسخ حذف شد.');
    }

    public function like(OKBTopic $topic, OKBReply $reply)
    {
        $user = UserService::user();
        StoreLike::store($user, $reply);
        $html = WebResponse::view(
            'AppComponent::like',
            ['entity' => $reply, 'route' => route('okb.topic.reply.like', ['topic' => $topic->id, 'reply' => $reply->id])]
        )->render();

        return response()->json($html);
    }

    public function verify(OKBTopic $topic, OKBReply $reply)
    {
        $user = UserService::user();
        $reply->verify();

        return JsonResponse::success('پاسخ تایید شد.');
    }
}
