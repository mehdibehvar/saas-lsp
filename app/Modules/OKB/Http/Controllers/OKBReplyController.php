<?php

namespace App\Modules\OKB\Http\Controllers;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\User\Facades\UserService;
use App\Core\General\Services\Like\StoreLike;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use App\Modules\OKB\Entities\OKBReply;
use App\Modules\OKB\Validators\OKBReplyValidator;
use App\Modules\OKB\Entities\OKBTopic;

class OKBReplyController
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {

    }

    public function reply(Request $request, OKBTopic $topic)
    {
        // TODO: authorize
        $replyValidator = OKBReplyValidator::validateOrFail($request->all());
        $replier = UserService::user();

//        $fileData = json_decode($replyValidator->get('attachment'), true);
//        $attachment = Attachment::createOrUpdate($fileData,'پاسخ به تاپیک');
        $reply = $topic->reply($replier, $replyValidator->get('content'));

        if ($replyValidator->get('unique_id')){
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $replyValidator->get('unique_id'),
                entityId: $reply->id,
                entityType: $reply->getMorphClass()
            ));
        }

        return JsonResponse::success('پاسخ با موفقیت ثبت شد.', compact('reply'));
    }

    public function update(Request $request, OKBTopic $topic, OKBReply $reply)
    {
        $replyValidator = OKBReplyValidator::validateOrFail($request->all());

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
            'Component::like',
            ['entity' => $reply, 'route' => route('okb.topic.reply.like', ['topic' => $topic->id, 'reply' => $reply->id])]
        )->render();

        return JsonResponse::success('', ['html' => $html]);
    }

    public function verify(OKBTopic $topic, OKBReply $reply)
    {
        $user = UserService::user();
        $reply->verify();

        return JsonResponse::success('پاسخ تایید شد.');
    }
}
