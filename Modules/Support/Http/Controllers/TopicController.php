<?php

namespace Modules\Support\Http\Controllers;

use Modules\Core\Enums\AttachmentType;
use Illuminate\Http\Request;
use Modules\Core\Entities\Attachment;
use Modules\Support\Entities\Topic;
use Modules\Support\Http\Requests\EditTopicRequest;
use Modules\Support\Http\Requests\OpenTopicRequest;
use Services\User\UserService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Modules\Support\Enums\Subject;

// TODO: Find App\Core\Http\Request class.
// TODO: Find App\Core\Http\ResponseFactory class.
// TODO: Find App\Modules\Product\Models\Product\ProductItem class.
// TODO: Find App\Modules\Product\Models\Attachment\Attachment class.
// TODO: Find App\Modules\Product\Models\Attachment\AttachmentType class.
// TODO: Find App\Utilities\FlashMessage class.

class TopicController
{
    public function open(OpenTopicRequest $request, int $productItemId): JsonResponse
    {
        //$user = current_user();
        $user = UserService::user();

        //$productItem = ProductItem::find($productItemId);
        $productItem = null;

        $title = $request->get('title');
        $subject = $request->get('subject');
        $content = $request->get('content');
        $isAnonymous = $request->has('is_anonymous') && $request->get('is_anonymous') === 'true';

        //$attachment = $this->fetchAttachment($request);
        $topic = Topic::new($user, $title, $content, $productItem, $isAnonymous, $request->file('attachment'));

        $topic->subject = Subject::QUESTION;
        if ($subject == Subject::TIP) {
            $topic->subject = Subject::TIP;
        }
        $topic->save();

        /*FlashMessage::success('با موفقیت ثبت شد');
        return ResponseFactory::json([
            'success' => true,
            'message' => 'سوال با موفقیت ایجاد شد'
        ]);*/
        return response()->json([
                                    'success' => true,
                                    'message' => 'سوال با موفقیت ایجاد شد',
                                ]);
    }

    public function edit(EditTopicRequest $request, int $topic_id): JsonResponse
    {
        $topic = Topic::query()->find($topic_id);
        $user = UserService::user();

        if (! $topic->canEditBy($user)) {
            //return ResponseFactory::json(['success' => false, 'message' => 'اجازه ویرایش این محتوا را ندارید'], 403);
            return response()->json(['success' => false, 'message' => 'اجازه ویرایش این محتوا را ندارید'], 403);
        }

        $title = $request->get('title');
        $content = $request->get('content');

        if (! is_null($title)) {
            $topic->title = $title;
        }

        if (! is_null($content)) {
            $topic->content = $content;
        }

        $topic->save();

        //return ResponseFactory::json(['success' => true, 'message' => 'ذخیره شد. کمی صبر کنید ...'], 200);
        return response()->json(['success' => true, 'message' => 'ذخیره شد. کمی صبر کنید ...'], 200);
    }

    private function fetchAttachment(Request $request): ?Attachment
    {
        $rawAttachment = json_decode(stripslashes($request->get('attachment')));
        if ($rawAttachment) {
            return new Attachment([
                'title' => 'فایل ضمیمه',
                'url' => $rawAttachment->uri,
                'size' => intval($rawAttachment->size),
                'duration' => intval($rawAttachment->duration),
                'type' => AttachmentType::ATTACHMENT,
                'created_by' => auth()->id(),
            ]);
        }
        return null;
    }
}
