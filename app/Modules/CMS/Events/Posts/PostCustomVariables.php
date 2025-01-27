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

namespace App\Modules\CMS\Events\Posts;

use App\Core\General\Contracts\Events\BusinessEvent;
use App\Core\User\Entities\User;

trait PostCustomVariables
{
    public static function customVariables(): array
    {
        return array_merge(
            parent::customVariables(),
            [
                '#post.title#' => static function (self $event) {
                    return $event->post->title;
                },
                '#post.slug#' => static function (self $event) {
                    return $event->post->slug;
                },
                '#post.creator.display_name#' => static function (self $event) {
                    return $event->creator->display_name ?? User::find($event->post->creator_id)->display_name;
                },
                '#post.author.display_name#' => static function (self $event) {
                    return $event->author->display_name ?? User::find($event->post->author_id)->display_name;
                },
                '#post.type#' => static function (self $event) {
                    return $event->post->type->toPersian();
                },
                '#post.status#' => static function (self $event) {
                    return $event->post->status->toPersian();
                },
            ]
        );

    }
}
