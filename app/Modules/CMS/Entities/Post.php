<?php

namespace Modules\CMS\Entities;

use Core\Comment\Entities\Comment;
use Core\Term\Entities\Term;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\CMS\Database\factories\PostFactory::new();
    }

    public function terms()
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'entity');
    }
}
