<?php

namespace Modules\Support\Http\Controllers\Topic;

use App\Core\User\Facades\UserService;
use Illuminate\Http\RedirectResponse;
use Modules\Support\Entities\Topic;

class SingleTopicController
{
    public function single($id)
    {
        $user = UserService::user();
        $topic = Topic::query()
            ->with(['replies', 'replies.attachments', 'attachments'])
            ->find($id);

        if (! $topic) {
            return $this->topicNotFound();
        }

        $topic->addViews();

        if ($user->id == $topic->creator_id) {
            $topic->updateCreatorLastSeen();
        }

        dump($topic);
    }

    public function toggleSubject($id): RedirectResponse
    {
        $user = UserService::user();
        $topic = Topic::query()->find($id);

        if (! $topic) {
            return $this->topicNotFound();
        }

        if (! $this->canManage($user)) {
            abort(403);
        }

        $topic->toggleSubject();

        return back();
    }

    public function delete($id): RedirectResponse
    {
        $user = UserService::user();
        $topic = Topic::query()->find($id);

        if (! $topic) {
            return $this->topicNotFound();
        }

        if (! $this->canManage($user)) {
            abort(403);
        }

        $topic->delete();

        return redirect()->route('support')
            ->with('success', "تاپیک $topic->title حذف شد.");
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

