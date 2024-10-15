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

namespace App\Core\Comment\Listeners;

use App\Core\Comment\Entities\Comment;
use App\Modules\CMS\Entities\Post;
use Illuminate\Support\Str;

class ApplyRateToEntityType
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    public function handle($event): void
    {
        $comment = $event->comment;

        $this->handleByEntityType($comment);
    }

    private function handleByEntityType(Comment $comment): void
    {
        $methodName = \sprintf('addRateTo%s', ucfirst(Str::camel($comment->entity_type)));
        if (method_exists($this, $methodName)) {
            $this->{$methodName}($comment);
        }
    }

    private function addRateToCmsPosts($comment): void
    {
        $post = Post::find($comment->entity_id);

        $rate         = 0;
        $commentCount = 0;
        Comment::query()
            ->where('entity_id', $post->id)
            ->where('entity_type', 'cms_posts')->each(static function ($comment) use (&$rate, &$commentCount): void {
                $commentRate = $comment->rate;
                if (null !== $commentRate) {
                    $rate += $comment->rate;
                    ++$commentCount;
                }
            })
        ;
        if (0 === $rate && 0 === $commentCount) {
            $post->rates = 0;
        } else {
            $rateAverage = $rate / $commentCount;
            $post->rates = $rateAverage;
        }

        $post->save();
    }
}
