<?php

namespace App\Modules\Support\Http\Controllers\API;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\Support\Http\Filters\TopicsFilter;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    private array $mapEntityType = [
        'product_item' => ProductItem::class,
    ];

    public function list(Request $request)
    {
        $topicsFilter = new TopicsFilter();
        $topics = $topicsFilter
            ->search($request->get('s'))
            ->entityItem(
                $request->get('entity_id'),
                ($this->mapEntityType[$request->get('entity_type')] ?? null),
            )
            ->creator(User::find($request->get('user_id')))
            ->status($request->get('status'))
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        return JsonResponse::success('', [$topics->toArray()]);
    }

    public function find(Request $request, $id)
    {
        $topicsFilter = new TopicsFilter();
        $topic = $topicsFilter
            ->cloneQuery()
            ->find($id);

        if (!$topic) {
            return JsonResponse::notFound('');
        }

        return JsonResponse::success('', $topic->toArray());
    }
}
