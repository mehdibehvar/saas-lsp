<?php

namespace Modules\Support\Http\Controllers\Topic;

use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Modules\Support\Http\Filters\TopicsFilter;

class TopicListingController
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

        // TODO: $entityType
        $entityType = null;
        $topics = (new TopicsFilter)
            ->status($request->get('status'))
            ->search($request->get('title'))
            ->entityItem($request->get('product_id'), $entityType)
            ->orderByStudents()
            ->paginate($pagesize);

        dd(
            ['topics' => $topics, 'user' => $user]
        );
    }
}
