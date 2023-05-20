<?php

namespace App\Modules\CMS\Entities;

use App\Core\Term\Entities\Term;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class CMSHooks extends Model
{
    use HasFactory;

    protected $fillable = [];
    protected $table = 'cms_hooks';

    protected static function newFactory()
    {
        return \App\Modules\CMS\Database\factories\CMSHooksFactory::new();
    }

    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')->withPivot(['is_main', 'term_type']);
    }
}
