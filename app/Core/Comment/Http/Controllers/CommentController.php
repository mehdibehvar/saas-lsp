<?php

namespace Core\Comment\Http\Controllers;

use Core\Comment\Entities\Comment;
use Core\Comment\Enums\CommentStatus;
use Core\Comment\Http\Filters\CommentFilter;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;
use Modules\CMS\Entities\Post;

class CommentController extends Controller
{
    public function list(Request $request)
    {
        $paginateComments = (new CommentFilter)
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byEntityType($request->get('et'))
            ->byEntityId($request->get('ei'))
//            ->with('commentable')
            ->latest();

        if ($request->get('status') == 'mine')
            $paginateComments->isMine();
        if ($request->get('status') != CommentStatus::Trash->value)
            $paginateComments->where('status', '!=', CommentStatus::Trash->value);
        if ($request->get('status') != CommentStatus::Spam->value)
            $paginateComments->where('status', '!=', CommentStatus::Spam->value);
        $paginateComments = $paginateComments->paginate();


        $commentsCount = Comment::groupBy('status')->select('status', DB::raw('count(*) as total'));
        if (!empty($request->get('et')))
            $commentsCount->where('entity_type', 'LIKE', '%Post');
        if (!empty($request->get('ei')))
            $commentsCount->where('entity_id', $request->get('ei'));
        $commentsCount = $commentsCount->get();
        $allCommentsCount = $commentsCount->where('status', '!=', 'trash')->where('status', '!=', 'spam')->pluck('total', 'status');
        $commentsCount = $commentsCount->pluck('total', 'status');

        return app_view('module.core.comment.list', compact('paginateComments', 'allCommentsCount', 'commentsCount'));
    }
}
