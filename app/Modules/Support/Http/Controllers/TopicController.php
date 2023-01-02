<?php

namespace Modules\Support\Http\Controllers;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\ResponseFactory;
use Core\Attachment\Entities\Attachment;
use Core\Persona\Entities\Persona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;
use Modules\Support\Events\TopicStored;
use Modules\Support\Http\Filters\TopicsFilter;
use Modules\Support\Validators\TopicValidator;
use Symfony\Component\HttpFoundation\JsonResponse;

class TopicController
{
    public function all(Request $request)
    {
        $pagesize = 100;
        $user = UserService::user();

        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('title'))
            ->entityItem($request->get('entity_id'), $request->get('entity_type'))
            ->orderByStudents()
            ->paginate($pagesize);

        return view('module.support.topic.list',
                    compact('topics', 'user'));
    }

    public function list(Request $request)
    {
        $user = UserService::user();
        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('s'))
            ->creator($user)
            ->orderByTeam()
            ->orderBy('creator_id', 'DESC')
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        return WebResponse::appView('module.support.topic.list', compact('topics'));
    }

    public function screen(Topic $topic)
    {
        $user = UserService::user();
        $topic->load(['replies', 'replies.attachments', 'attachments']);

        /*$topic->addViews();
        if ($user->id == $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }*/

        return WebResponse::appView('module.support.topic.single', compact('topic'));
    }

    public function add()
    {
        return WebResponse::appView('module.support.topic.form');
    }

    public function createOrUpdate(Request $request, Topic $topic): JsonResponse
    {
        $topicValidator = TopicValidator::validateOrFail($request->all());
        $user = UserService::user();

        if ($topic->exists) {
            $entity = $topic->entity;
        } else {
            // TODO: fix topic entity relation.
            //$model = base64_decode($topicValidator->get('entity_type'));
            //$entity = $model::query()->find($topicValidator->get('entity_id'));
            $entity = Persona::query()->first();
            $topic = new Topic;
            $topic->creator()->associate($user);
            $topic->entity()->associate($entity);
        }

        $topic->category_id = $topicValidator->get('category');
        $topic->title = $topicValidator->get('title');
        $topic->content = $topicValidator->get('content');
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = (bool) $topicValidator->get('is_anonymous');
        $topic->subject = $topicValidator->get('subject') ?? Subject::QUESTION;
        $topic->created_at = now();
        $topic->save();

        $attachment = Attachment::createOrUpdate($request->get('attachment'), $topicValidator->get('title'));
        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        event(new TopicStored($topic, $user));

        return ResponseFactory::json('تاپیک با موفقیت ذخیره شد');
    }

    public function delete(Topic $topic): RedirectResponse
    {
        $topic->delete();

        return ResponseFactory::json("تاپیک $topic->title حذف شد.");
    }
}
