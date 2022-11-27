<?php

namespace Core\Comment\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Core\Database\factories\CommentFactory::new();
    }

    public function commentable()
    {
        return $this->morphTo();
    }
}
