<?php

namespace App\Core\Comment\Http\Controllers;

use App\Core\Comment\Events\CommentApproved;
use App\Core\Comment\Events\CommentCreated;
use App\Core\Comment\Events\CommentDeleted;
use App\Core\Comment\Events\CommentUpdated;
use App\Core\Comment\Validators\CreateCommentValidator;
use App\Core\Comment\Validators\PartialUpdateCommentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Http\Filters\CommentFilter;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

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
            $commentsCount->where('entity_type', 'LIKE', $request->get('et'));
        if (!empty($request->get('ei')))
            $commentsCount->where('entity_id', $request->get('ei'));
        $commentsCount = $commentsCount->get();
        $allCommentsCount = $commentsCount->where('status', '!=', 'trash')->where('status', '!=', 'spam')->pluck('total', 'status');
        $commentsCount = $commentsCount->pluck('total', 'status');
        $currentUser = UserService::user();

        $currentUserCommentCounts = Comment::where('author_id', $currentUser->id)->orWhere('author_email', $currentUser->email)->count();

        return WebResponse::view('modules.core.comment.list', compact('paginateComments', 'allCommentsCount', 'commentsCount', 'currentUser', 'currentUserCommentCounts'));
    }

    public function create(Request $request)
    {
        CreateCommentValidator::validateOrFail($request->all());
        $comment = Comment::create(
            array_merge($request->all(), [
                'entity_id' => $request->get('ei'),
                'entity_type' => $request->get('et')
            ])
        );

        event(new CommentCreated($comment, UserService::user()));

        return JsonResponse::json('کامنت با موفقیت ثبت شد!', Response::HTTP_ACCEPTED);
    }

    public function partialUpdate(Request $request, Comment $comment)
    {
        PartialUpdateCommentValidator::validateOrFail($request->all());
        $comment->update($request->all());

        event(new CommentUpdated($comment, UserService::user()));

        if ($comment->status == 'approved') event(new CommentApproved($comment, UserService::user()));

        return JsonResponse::json('کامنت با موفقیت بروز شد!', Response::HTTP_ACCEPTED);
    }

    public function delete(Comment $comment)
    {
        $comment->delete();

        event(new CommentDeleted($comment, UserService::user()));

        return JsonResponse::json('کامنت با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }
}
