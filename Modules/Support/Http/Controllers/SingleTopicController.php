<?php

namespace Modules\Support\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Support\Entities\Reply;
use Modules\Support\Entities\Topic;
use Services\User\UserService;

// TODO: Find App\Utilities\FlashMessage class.
// TODO: Find App\Core\Http\ResponseFactory class.
// TODO: Find App\Utilities\Url class.

class SingleTopicController
{
    public function single($id)
    {
        $user = UserService::user();
        $topic = Topic::query()
            ->with(['replies', 'replies.attachments', 'attachments'])
            ->find($id);

        if (! $topic) {
            //FlashMessage::warning('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
            //return ResponseFactory::redirect('/app/support');

            return $this->topicNotFound();
        }

        $topic->addViews();

        if ($user->id == $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }

        dump($topic);
        //return ResponseFactory::view('app.support.topic.index', ['topic' => $topic]);
    }

    public function toggleSubject($id): RedirectResponse
    {
        $user = UserService::user();
        $topic = Topic::query()->find($id);

        if (! $topic) {
            //FlashMessage::warning('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
            //return ResponseFactory::redirect('/app/support');

            return $this->topicNotFound();
        }

        // $user->is('administrator','support_manager','super_mentor') && isset($_GET['delete']) && $_GET['delete'] == $id
        if (! $this->canManage($user)) {
            abort(403);
        }

        $topic->toggleSubject();

        //return ResponseFactory::redirect(Url::get_current_url(1));

        return back();
    }

    public function delete($id): RedirectResponse
    {
        $user = UserService::user();
        $topic = Topic::query()->find($id);

        if (! $topic) {
            //FlashMessage::warning('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
            //return ResponseFactory::redirect('/app/support');

            return $this->topicNotFound();
        }

        // $user->is('administrator','support_manager','super_mentor') && isset($_GET['delete']) && $_GET['delete'] == $id
        if (! $this->canManage($user)) {
            abort(403);
        }

        $topic->delete();
        //FlashMessage::warning("تاپیک $topic->title حذف شد.");
        //return ResponseFactory::redirect('/app/support');

        return redirect()->route('support')
            ->with('success', "تاپیک $topic->title حذف شد.");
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

    private function topicNotFound(): RedirectResponse
    {
        return redirect()->route('support.all')
            ->withErrors('تاپیک مربوطه موجود نیست و یا اینکه حذف شده است');
    }

    private function canManage($user): bool
    {
        return $user->hasRole('administrator') ||
            $user->hasRole('support_manager') || $user->hasRole('super_mentor');
    }
}

