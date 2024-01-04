<?php

namespace App\Modules\CMS\Events\Posts;

use App\Core\User\Facades\UserService;

trait PostCustomVariables
{
    public static function customVariables(): array
    {
        return [
            'post.title' => function (self $event) {
                return $event->post->title;
            },
            'post.slug' => function (self $event) {
                return $event->post->slug;
            },
            'post.creator.display_name' => function (self $event) {
                return $event->creator->display_name ?? UserService::find($event->post->creator_id)->display_name;
            },
            'post.author.display_name' => function (self $event) {
                return $event->author->display_name ?? UserService::find($event->post->author_id)->display_name;
            },
            'post.type' => function (self $event) {
                return $event->post->type->toPersian();
            },
            'post.status' => function (self $event) {
                return $event->post->status->toPersian();
            },
        ];
    }
}
