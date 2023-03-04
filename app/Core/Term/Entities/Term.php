<?php

namespace App\Core\Term\Entities;

use App\Modules\CMS\Entities\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Core\Term\Database\Factories\TermFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class Term extends Model
{
    use HasFactory, SoftDeletes;
    use EntityHasMetadataTrait;

    protected $table = 'core_terms';
    protected $perPage = 20;
    protected $guarded = [];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Term', 'عبارت');
	}

    protected static function newFactory()
    {
        return TermFactory::new();
    }

    public function posts()
    {
        return $this->morphedByMany(Post::class, 'entity', 'termmables');
    }

    // relation for term children
    public function terms()
    {
        return $this->hasMany(Term::class, 'parent_id', 'id');
    }

    // relation for term parent
    public function term()
    {
        return $this->belongsTo(Term::class, 'parent_id', 'id');
    }
}
