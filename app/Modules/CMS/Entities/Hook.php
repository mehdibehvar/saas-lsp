<?php

namespace App\Modules\CMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DatesInFa;
use App\Core\Term\Entities\Term;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Hook extends BaseModel
{
    use HasFactory, SoftDeletes, HasAttachment, DatesInFa;

    protected $fillable = [
        'title_fa',
        'title_en',
        'slug',
        'description',
        'file',
        'banner',
        'status',
        'persona_ids'
    ];
    protected $table = 'cms_hooks';
    protected $casts = [
        'status' => HookStatus::class,
        'persona_ids' => 'array',
    ];

    protected static function newFactory()
    {
        return \App\Modules\CMS\Database\factories\HooksFactory::new();
    }

    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')->withPivot(['is_main', 'term_type']);
    }

    public function getMainCategoryAttribute()
    {
        return $this->terms->where('pivot.is_main', true)->first() ?? null;
    }

    public function getBannerDownloadLinkAttribute()
    {
        return Storage::url($this->attributes['banner']);
    }

    public function getFileDownloadLinkAttribute()
    {
        return Storage::url($this->attributes['file']);
    }
}
