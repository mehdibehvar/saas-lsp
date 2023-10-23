<?php

namespace App\Core\Comment\Http\Controllers\API;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Events\CommentCreated;
use App\Core\Comment\Events\RateIsGiven;
use App\Core\Comment\Http\Filters\CommentFilter;
use App\Core\Comment\Validators\CreateCommentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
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

    public function create(Request $request)
    {
        //TODO: Must not be able to reply another replye
        $createCommentValidator = CreateCommentValidator::fromRequest($request->all());
        if ($createCommentValidator->hasErrors() or $createCommentValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($createCommentValidator->errorsForApi()[0]);
        }
        $author = null;
        if ($request->has('user_code') and !is_null($request->get('user_code'))) {
            $author = User::findByCode($request->has('user_code'));
        }

        try {
            $comment = Comment::create([
                'author_name' => $author?->real_name ?? $createCommentValidator->get('author_name'),
                'author_email' => $author?->email ?? $createCommentValidator->get('author_email'),
                'content' => $createCommentValidator->get('content'),
                'author_id' => $author?->id ?? null,
                'ip' => $createCommentValidator->get('ip'),
                'entity_id' => $createCommentValidator->get('entity_id'),
                'entity_type' => $createCommentValidator->get('entity_type'),
                'meta' => json_encode(['rate' => $createCommentValidator->get('rate')]),
                'parent_id' => $createCommentValidator->get('parent_id'),
            ]);

            event(new CommentCreated($comment, UserService::user()));
            event(new RateIsGiven($comment));
        } catch (\Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }

        return JsonResponse::success(sprintf("ممنون %s عزیز، نظر شما ثبت شد", ($author?->real_name ?? $createCommentValidator->get('author_name'))));
    }
}
