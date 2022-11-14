<?php

namespace Modules\Support\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Modules\Support\Entities\Topic;
use Modules\Support\Entities\Mentor;
use Illuminate\Database\Eloquent\Builder;
use Modules\Support\Enums\TopicStatus;
use Services\User\UserService;

// TODO: Find App\Core\Http\ResponseFactory class.
// TODO: Find App\Utilities\Pagination; class.
// TODO: Find App\Modules\Product\Models\Product\Product; class.

class TopicListingController
{
    # status asc ||| (case when status = 1 then ~0 else 2 end) desc , updated_at desc
    # 'status asc, LEAST(opened_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'
    private const RAW_ORDERBY_STUDENTS = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    private const RAW_ORDERBY_TEAM = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    public function delete(Request $request, $topic_id)
    {
        // TODO: authorize Topics.
        // authorize(['administrator']);
    }

    public function execute(Request $request)
    {
        $pagesize = 30;
        $user = UserService::user();
        $createdByMe = $request->has('created_by_me') && $request->get('created_by_me') === '1';

        $productId = $request->get('product_id');
        $query = Topic::query()
            ->when($request->has('status'), function (Builder $query) use ($request) {
                $query->where('status', (int) $request->get('status'));
            })
            ->when($request->has('title'), function (Builder $query) use ($request) {
                $query->where('title', 'LIKE', '%'.str_replace(' ', '%', $request->get('title')).'%');
            })
            ->when($productId, function (Builder $query) use ($productId) {
                $query->where('product_id', $productId);
            });

        if ($createdByMe || $user->just_a_subscriber()) {
            $query = $query->where('creator_id', $user->ID)
                ->orderByRaw(self::RAW_ORDERBY_STUDENTS);
        } else {
            $query = $query->where(function (Builder $builder) use ($productId, $user) {
                if (is_null($productId)) {
                    $productIds = [];
                    /*TODO: $productIds = Product::query()
                        ->select('id')
                        ->where('teacher_id', $user->ID)
                        ->orWhere('teacher2_id', $user->ID)
                        ->orWhere('teacher3_id', $user->ID);*/

                    $mentorProductId = Mentor::query()
                        ->select('model_id')
                        // TODO: ->where('model_type', '=', Item::class)
                        ->where('user_id', $user->ID);
                    $builder->whereIn('product_id', $productIds)
                        ->orWhereIn('product_id', $mentorProductId);
                } else {
                    $builder->where('product_id', $productId);
                }
            })->orderByRaw(self::RAW_ORDERBY_TEAM);
        }

        // if (!$request->has('status'))
        //     $query->whereIn('status', [TopicStatus::OPENED()->__toString(), TopicStatus::OWNER_REPLIED()->__toString(), TopicStatus::OTHERS_REPLIED()->__toString()]);

        $topics = $query->paginate($pagesize);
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
        $topics = Topic::query()
            ->when($request->has('status'), function (Builder $query) use ($request) {
                $query->where('status', '=', (int) $request->get('status'));
            })
            ->when(! $request->has('status'), function (Builder $query) use ($request) {
                $query->whereIn('status', [TopicStatus::OPENED, TopicStatus::OWNER_REPLIED, TopicStatus::OTHERS_REPLIED]);
            })
            ->when($request->has('title'), function (Builder $query) use ($request) {
                $query->where('title', 'LIKE', '%'.$request->get('title').'%');
            })
            ->when($request->has('product_id'), function (Builder $query) use ($request) {
                $query->where('model_id', $request->get('product_id'));
                // TODO: ->where('model_type', '=', Item::class);
            })
            ->orderByRaw(self::RAW_ORDERBY_STUDENTS)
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
