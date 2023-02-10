<?php

namespace App\Core\Comment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Http\Filters\CommentFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class CommentController extends Controller
{
    public function list(Request $request)
    {
        $paginateComments = (new CommentFilter)
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byEntityType($request->get('et'))
            ->byEntityId($request->get('ei'))
            ->with('commentable')
            ->latest()
            ->paginate();


        $commentsCount = Comment::groupBy('status')->select('status', DB::raw('count(*) as total'));
        if (!empty($request->get('et')))
            $commentsCount->where('entity_type', 'LIKE', '%Post');
        if (!empty($request->get('ei')))
            $commentsCount->where('entity_id', $request->get('ei'));
        $commentsCount = $commentsCount->get();
        $allCommentsCount = $commentsCount->where('status', '!=', 'trash')->where('status', '!=', 'spam')->pluck('total', 'status');
        $commentsCount = $commentsCount->pluck('total', 'status');

        return WebResponse::appView('module.core.comment.list', compact('paginateComments', 'allCommentsCount', 'commentsCount'));
    }
}
