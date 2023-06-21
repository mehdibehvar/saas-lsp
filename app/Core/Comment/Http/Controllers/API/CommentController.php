<?php

namespace App\Core\Comment\Http\Controllers\API;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Http\Filters\CommentFilter;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function list(Request $request)
    {
        $commentsFilter = new CommentFilter();
        $comments = $commentsFilter
            ->byEntityType($request->get('entity_type'))
            ->byEntityId($request->get('entity_id'))
            ->cloneQuery();

        $comments = $comments->where('status', CommentStatus::Approved)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        return JsonResponse::success('', ($comments?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {

    }
}
