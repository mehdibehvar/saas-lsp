<?php

namespace Core\Term\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\CMS\Entities\Post;

class Term extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Core\Database\factories\TermFactory::new();
    }

    public function posts()
    {
        return $this->morphedByMany(Post::class, 'entity', 'termmables');
    }
}
