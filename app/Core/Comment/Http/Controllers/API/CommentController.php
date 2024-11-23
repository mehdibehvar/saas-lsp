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

namespace App\Core\Comment\Http\Controllers\API;

use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Events\CommentCreated;
use App\Core\Comment\Events\RateIsGiven;
use App\Core\Comment\Http\Filters\CommentFilter;
use App\Core\Comment\Validators\CreateCommentValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function list(Request $request)
    {
        $commentsFilter = new CommentFilter();
        $comments       = $commentsFilter
            ->byEntityType($request->get('entity_type'))
            ->byEntityId($request->get('entity_id'))
            ->cloneQuery()
        ;

        $comments = $comments->where('status', CommentStatus::Approved)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'))
        ;

        return JsonResponse::success('', $comments?->toArray() ?? []);
    }

    public function find(Request $request, $id): void
    {
    }

    public function create(Request $request)
    {
        // TODO: Must not be able to reply another replye
        $createCommentValidator = CreateCommentValidator::fromRequest($request->all());

        if ($createCommentValidator->hasErrors() || $createCommentValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($createCommentValidator->errorsForApi()[0]);
        }

        $author = Auth::user();

        try {
            $comment = Comment::create([
                'author_name'  => html_anti_xss($author?->real_name ?? $createCommentValidator->get('author_name')),
                'author_email' => html_anti_xss($author?->email ?? $createCommentValidator->get('author_email')),
                'content'      => html_anti_xss($createCommentValidator->get('content')),
                'author_id'    => $author?->id ?? null,
                'ip'           => $createCommentValidator->get('ip'),
                'entity_id'    => $createCommentValidator->get('entity_id'),
                'entity_type'  => $createCommentValidator->get('entity_type'),
                'meta'         => [
                    'rate' => $createCommentValidator->get('rate')
                ],
                'parent_id'    => $createCommentValidator->get('parent_id'),
            ]);

            event(new CommentCreated($comment, $author));
            event(new RateIsGiven($comment));
        } catch (\Exception $exception) {
            return JsonResponse::serviceUnavailable($exception->getMessage());
        }

        return JsonResponse::success(\sprintf('ممنون %s عزیز، نظر شما ثبت شد', $author?->real_name ?? $createCommentValidator->get('author_name')));
    }
}
