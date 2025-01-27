<?php

namespace App\Core\Comment\Events;

trait CommentCustomVariables
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#comment.author.name#' => function (self $event) {
                    return $event->creator->display_name ?? $event->comment->author_name;
                },
                '#comment.author.email#' => function (self $event) {
                    return $event->creator->email ?? $event->comment->author_email;
                },
                '#comment.content#' => function (self $event) {
                    return $event->comment->content;
                },
                '#comment.ip#' => function (self $event) {
                    return $event->comment->ip;
                },
                '#comment.status#' => function (self $event) {
                    return $event->comment->status->toPersian();
                },
            ]
        );
    }
}
