<?php

namespace App\Core\Comment\Events;

use App\Core\Comment\Entities\Comment;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RateIsGiven
{
    use SerializesModels, Dispatchable;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(public Comment $comment)
    {

    }
}
