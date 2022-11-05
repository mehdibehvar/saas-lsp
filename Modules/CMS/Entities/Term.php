<?php

namespace Modules\CMS\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Term extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'slug',
        'name_en',
        'name_fa',
        'related_keywords',
        'content',
        'media',
        'meta',
        'is_tech',
        'parent_id',
    ];

    protected static function newFactory()
    {
        return \Modules\CMS\Database\factories\TermFactory::new();
    }
}
