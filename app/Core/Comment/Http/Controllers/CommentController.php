<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Comment\Http\Controllers;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Events\CommentApproved;
use App\Core\Comment\Events\CommentCreated;
use App\Core\Comment\Events\CommentDeleted;
use App\Core\Comment\Events\CommentUpdated;
use App\Core\Comment\Http\Filters\CommentFilter;
use App\Core\Comment\Validators\CreateCommentValidator;
use App\Core\Comment\Validators\PartialUpdateCommentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    public function list(Request $request)
    {
        $paginateComments = (new CommentFilter())
            ->search($request->get('s'))
            ->byStatus($request->get('status'))
            ->byEntityType($request->get('et'))
            ->byEntityId($request->get('ei'))
            ->with('commentable')
            ->latest()
            ->paginate()
        ;

        $commentsCount = Comment::query();

        if (!empty($request->get('et'))) {
            $commentsCount->where('entity_type', 'LIKE', $request->get('et'));
        }
        if (!empty($request->get('ei'))) {
            $commentsCount->where('entity_id', $request->get('ei'));
        }

        // Get counts for all statuses
        $statusCounts = $commentsCount->clone()
            ->groupBy('status')
            ->select('status', DB::raw('count(*) as total'))
            ->get()
            ->mapWithKeys(static fn ($item) => [
                $item->status->value => $item->total,
            ])
        ;

        // Calculate total excluding trash and spam
        $allCount = $commentsCount->clone()
            ->whereNotIn('status', [CommentStatus::Trash, CommentStatus::Spam])
            ->count()
        ;

        // Combine all counts
        $commentsCount        = $statusCounts->all();
        $commentsCount['all'] = $allCount;

        $currentUser = Auth::user();

        $currentUserCommentCounts = Comment::where('author_id', $currentUser->id)->orWhere('author_email', $currentUser->email)->count();

        return WebResponse::view('modules.core.comment.list', compact('paginateComments', 'commentsCount', 'currentUser', 'currentUserCommentCounts'));
    }

    public function create(Request $request)
    {
        CreateCommentValidator::validateOrFail($request->all());
        $comment = Comment::create(
            array_merge($request->all(), [
                'entity_id'   => $request->get('ei'),
                'entity_type' => $request->get('et'),
            ])
        );

        event(new CommentCreated($comment, Auth::user()));

        return JsonResponse::json('کامنت با موفقیت ثبت شد!', Response::HTTP_ACCEPTED);
    }

    public function partialUpdate(Request $request, Comment $comment)
    {
        PartialUpdateCommentValidator::validateOrFail($request->all());
        $comment->update($request->all());

        event(new CommentUpdated($comment, Auth::user()));

        if ('approved' === $comment->status) {
            event(new CommentApproved($comment, Auth::user()));
        }

        return JsonResponse::json('کامنت با موفقیت بروز شد!', Response::HTTP_ACCEPTED);
    }

    public function delete(Comment $comment)
    {
        $comment->delete();

        event(new CommentDeleted($comment, Auth::user()));

        return JsonResponse::json('کامنت با موفقیت حذف شد!', Response::HTTP_ACCEPTED);
    }
}
