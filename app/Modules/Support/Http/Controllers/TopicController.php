<?php

namespace Modules\Support\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;
use Modules\Support\Events\TopicStored;
use Modules\Support\Http\Filters\TopicsFilter;
use Modules\Support\Validators\TopicValidator;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class TopicController
{
    public function list(Request $request)
    {
        $pagesize = 30;
        $user = UserService::user();
        $createdByMe = $request->get('created_by_me') === '1';
        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('title'))
            ->product($request->get('product_id'))
            ->creator($user, $request->get('product_id'), $createdByMe);

        if ($createdByMe || $user->just_a_subscriber()) {
            $topics->orderByStudents();
        } else {
            $topics->orderByTeam();
        }

        $topics = $topics->orderBy('creator_id', $createdByMe)
            ->paginate($pagesize);

        dump(['topics' => $topics, 'user' => $user]);
    }

    public function all(Request $request)
    {
        // TODO: authorize Topics.
        $pagesize = 100;
        $user = UserService::user();

        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('title'))
            ->entityItem($request->get('entity_id'), $request->get('entity_type'))
            ->orderByStudents()
            ->paginate($pagesize);

        dd(
            ['topics' => $topics, 'user' => $user]
        );
    }

    public function createOrUpdate(Request $request): JsonResponse
    {
        $topicValidator = TopicValidator::validateOrFail($request->all());
        $user = UserService::user();

        if (($id = $request->route('id'))) {
            $topic = Topic::query()->find($id);
            $entity = $topic->entity;
        } else {
            $model = base64_decode($topicValidator->get('entity_type'));
            $entity = $model::query()->find($topicValidator->get('entity_id'));
            $topic = new Topic;
            $topic->creator()->associate($user);
            $topic->entity()->associate($entity);
        }

        $topic->title = $topicValidator->get('title');
        $topic->content = $topicValidator->get('content');
        $topic->product_id = $entity->product_id;
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = (bool) $topicValidator->get('is_anonymous');
        $topic->second = null;
        $topic->subject = ($subject = $topicValidator->get('subject') ?? Subject::QUESTION);
        $topic->created_at = now();
        $topic->save();

        $attachment = Attachment::new($request->get('attachment'), 'فایل ضمیمه', $user->id);
        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        event(new TopicStored($topic, $user));

        $topic->subject = Subject::QUESTION;
        if ($subject == Subject::TIP) {
            $topic->subject = Subject::TIP;
        }
        $topic->save();

        return ResponseFactory::json('سوال با موفقیت ذخیره شد');
    }

    public function single($id)
    {
        $user = UserService::user();
        $topic = Topic::query()
            ->with(['replies', 'replies.attachments', 'attachments'])
            ->find($id);
        if (! $topic) {
            return ResponseFactory::json('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است', Response::HTTP_NOT_FOUND);
        }

        $topic->addViews();
        if ($user->id == $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }

        dump($topic);
    }

    public function toggleSubject($id): RedirectResponse
    {
        // TODO: authorize.
        $topic = Topic::query()->find($id);
        if (! $topic) {
            return ResponseFactory::json('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است', Response::HTTP_NOT_FOUND);
        }

        $topic->toggleSubject();

        return back();
    }

    public function delete($id): RedirectResponse
    {
        // TODO: authorize.
        $topic = Topic::query()->find($id);

        if (! $topic) {
            return ResponseFactory::json('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است', Response::HTTP_NOT_FOUND);
        }
        $topic->delete();

        dd("تاپیک $topic->title حذف شد.");
    }
}
