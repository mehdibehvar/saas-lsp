<?php

namespace App\Modules\CMS\Services;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\Comment\Http\Resources\CommentResource;
use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Eloquent\Collection;

class PostCommentService
{
    public function __construct(private Post $post)
    {
    }


    public function comments()
    {
        $comments = $this->findAllRelatedComments();

        return CommentResource::collection($comments);
    }

    private function findAllRelatedComments(): Collection
    {
        return $this->post
            ->comments()
            ->with([
                'user.employee',
                'children' => function ($query) {
                    $query->where('status', CommentStatus::Approved->value);
                },
                'children.children' => function ($query) {
                    $query->where('status', CommentStatus::Approved->value);
                }
            ])
            ->orderByDesc('created_at')
            ->where('status', CommentStatus::Approved->value)
            ->where('parent_id', null)
            ->get();
    }
}
