<?php

namespace App\Core\Term\Entities;

use App\Core\Attribute\Entities\Attribute;
use App\Core\Term\Enums\TermModule;
use App\Modules\CMS\Entities\CMSHooks;
use App\Modules\CMS\Entities\Post;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\Shop\Entities\Product as ShopProduct;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Core\Term\Database\Factories\TermFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Term extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'core_terms';
    protected $perPage = 20;
    protected $guarded = [];
    protected $casts = [
        'module' => TermModule::class,
    ];

    protected static function newFactory()
    {
        return TermFactory::new();
    }

    public function posts()
    {
        return $this->morphedByMany(Post::class, 'entity', 'termmables');
    }

    public function hooks()
    {
        return $this->morphedByMany(CMSHooks::class, 'entity', 'termmables');
    }

    public function products()
    {
        return $this->morphedByMany(Product::class, 'entity', 'termmables');
    }

    public function shopProducts()
    {
        return $this->morphedByMany(ShopProduct::class, 'entity', 'termmables');
    }

    public function attributes()
    {
        return $this->morphedByMany(Attribute::class, 'entity', 'termmables');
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
