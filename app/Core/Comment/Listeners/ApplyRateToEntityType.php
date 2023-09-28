<?php

namespace App\Core\Comment\Listeners;


use App\Core\Comment\Entities\Comment;
use App\Core\Platform\Entities\Platform;
use App\Modules\CMS\Entities\Post;
use Illuminate\Support\Str;

class ApplyRateToEntityType
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function handle($event)
    {
        $comment = $event->comment;

        $this->handleByEntityType($comment);
    }

    private function handleByEntityType(Comment $comment): void
    {
        $methodName = sprintf("addRateTo%s", ucfirst(Str::camel($comment->entity_type)));
        if (method_exists($this, $methodName)) {
            $this->{$methodName}($comment);
        }
    }

    private function addRateToCmsPosts($comment): void
    {
        $post = Post::find($comment->entity_id);

        $rate = 0;
        $commentCount = 0;
        Comment::query()
            ->where('entity_id', $post->id)
            ->where('entity_type', 'cms_posts')->each(function ($comment) use (&$rate, &$commentCount) {
                $commentRate = $comment->rate;
                if (!is_null($commentRate)) {
                    $rate += $comment->rate;
                    $commentCount++;
                }
            });

        if ($rate == 0 and $commentCount == 0) {
            $post->rates = 0;
        } else {
            $rateAverage = $rate / $commentCount;
            $post->rates = $rateAverage;
        }

        $post->save();
    }
}
