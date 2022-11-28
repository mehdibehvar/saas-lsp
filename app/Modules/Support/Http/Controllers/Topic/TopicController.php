<?php

namespace Modules\Support\Http\Controllers\Topic;

use App\Core\User\Facades\UserService;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\Request;
use Modules\Support\Entities\Topic;
use Modules\Support\Validators\TopicValidator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Modules\Support\Enums\Subject;
use Symfony\Component\HttpFoundation\Response;

class TopicController
{
    public function open(Request $request): JsonResponse
    {
        $topicValidator = TopicValidator::validateOrFail($request->all());
        $user = UserService::user();

        $model = base64_decode($topicValidator->get('entity_type'));
        $entity = $model::query()->find($topicValidator->get('entity_id'));

        $title = $topicValidator->get('title');
        $subject = $topicValidator->get('subject');
        $content = $topicValidator->get('content');
        $isAnonymous = (bool) $topicValidator->get('is_anonymous');

        $attachment = Attachment::new($request->get('attachment'), 'فایل ضمیمه', $user->id);
        $topic = Topic::new($user, $title, $content, $entity, $isAnonymous, $attachment);

        $topic->subject = Subject::QUESTION;
        if ($subject == Subject::TIP) {
            $topic->subject = Subject::TIP;
        }
        $topic->save();

        return ResponseFactory::json('سوال با موفقیت ایجاد شد');
    }

    public function update(Request $request, int $topic_id): JsonResponse
    {
        $topicValidator = TopicValidator::validateOrFail($request->all());

        $topic = Topic::query()->find($topic_id);
        $user = UserService::user();

        if (! $topic->canEditBy($user)) {
            return ResponseFactory::json('اجازه ویرایش این محتوا را ندارید', Response::HTTP_FORBIDDEN);
        }

        $title = $topicValidator->get('title');
        $content = $topicValidator->get('content');

        if (! is_null($title)) {
            $topic->title = $title;
        }

        if (! is_null($content)) {
            $topic->content = $content;
        }

        $topic->save();

        return ResponseFactory::json('ذخیره شد. کمی صبر کنید ...');
    }
}
