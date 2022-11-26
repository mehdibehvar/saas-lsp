<?php

namespace Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Term extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return \Modules\CMS\Database\factories\TermFactory::new();
    }

    public function posts()
    {
        return $this->morphedByMany(Post::class, 'entity', 'termmables');
    }
}
