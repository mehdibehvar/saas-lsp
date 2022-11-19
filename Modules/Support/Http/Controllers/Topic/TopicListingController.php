<?php

namespace Modules\Support\Http\Controllers\Topic;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Modules\Support\Http\Filters\TopicsFilter;
use Services\User\UserService;

// TODO: Find App\Core\Http\ResponseFactory class.
// TODO: Find App\Utilities\Pagination; class.
// TODO: Find App\Modules\Product\Models\Product\Product; class.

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
        $topics->orderBy($user, $createdByMe)
            ->paginate($pagesize);

        // if (!$request->has('status'))
        //     $query->whereIn('status', [TopicStatus::OPENED()->__toString(), TopicStatus::OWNER_REPLIED()->__toString(), TopicStatus::OTHERS_REPLIED()->__toString()]);

        $paginator = new Paginator($topics, $pagesize, $request->get('page') ?? null);

        dump(['topics' => $topics, 'paginator' => $paginator, 'user' => $user, 'list_all' => 0]);
        //return ResponseFactory::view('app.support.list.index', ['topics' => $topics, 'paginator' => $paginator, 'user' => $user, 'list_all' => 0]);
    }

    public function all(Request $request)
    {
        // TODO: authorize Topics.
        //authorize(['edit_posts']);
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

        // TODO: App\Utilities\Pagination
        $paginator = new Paginator($topics, $pagesize, $request->get('page') ?? null);

        dump(
            ['topics' => $topics, 'paginator' => $paginator, 'user' => $user, 'list_all' => 1]
        );
        /*
         * TODO: ResponseFactory.
        return ResponseFactory::view(
            'app.support.list.index',
            ['topics' => $topics, 'paginator' => $paginator, 'user' => $user, 'list_all' => 1]
        );*/
    }
}
