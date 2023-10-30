<?php

namespace App\Modules\CMS\Jobs;

use App\Core\Comment\Entities\Comment;
use App\Core\User\Entities\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateUserPostComments implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private User $user)
    {
    }

    public function handle()
    {
        if (!$this->user->email) {
            return;
        }

        Comment::query()
            ->where('author_email', $this->user->email)
            ->where(function (Builder $query){
                $query
                    ->where('author_id', 0)
                    ->orWhereNull('author_id');
            })
            ->update([
                'author_id' => $this->user->id,
            ]);
    }
}
