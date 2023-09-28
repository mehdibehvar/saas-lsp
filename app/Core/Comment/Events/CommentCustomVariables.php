<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Enums\CommentStatus;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;

trait CommentCustomVariables
{
    public static function customVariables(): array
    {
        return [
            'comment.author.name' => function (self $event) {
                return $event->creator->display_name ?? $event->comment->author_name;
            },
            'comment.author.email' => function (self $event) {
                return $event->creator->email ?? $event->comment->author_email;
            },
            'comment.content' => function (self $event) {
                return $event->comment->content;
            },
            'comment.ip' => function (self $event) {
                return $event->comment->ip;
            },
            'comment.status' => function (self $event) {
                return CommentStatus::tryFrom($event->comment->status)->toPersian();
            },
        ];
    }
}
