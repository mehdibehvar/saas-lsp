<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Entities\Comment;
use Illuminate\Foundation\Events\Dispatchable;

class RateIsGiven
{
    use Dispatchable;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(public Comment $comment)
    {

    }
}
