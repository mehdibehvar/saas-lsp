<?php

namespace App\Modules\CMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DatesInFa;
use App\Core\Term\Entities\Term;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Hook extends BaseModel
{
    use HasFactory, SoftDeletes, HasAttachment, DatesInFa;

    protected $guarded = [];

    protected $table = 'cms_hooks';
    protected $casts = [
        'status' => HookStatus::class,
        'persona_ids' => 'array',
        'fields' => 'array'
    ];

    protected static function newFactory()
    {
        return \App\Modules\CMS\Database\factories\HooksFactory::new();
    }

    public function getMainCategoryAttribute()
    {
        return $this->terms->where('pivot.is_main', true)->first() ?? null;
    }

    public function getBannerDownloadLinkAttribute(): string
    {
        return Storage::url($this->attributes['banner']);
    }

    public function getFileDownloadLinkAttribute(): string
    {
        return Storage::url($this->attributes['file']);
    }

    public function getFileDownloadCountAttribute(): int
    {
        return $this->downloads()->sum('count');
    }

    public function getDownloadsCountAttribute(): int
    {
        return $this->downloads()->count();
    }

    public function getFormShortCodeAttribute(): string
    {
        return sprintf('[hook type=form id=%s][/hook]', $this->id);
    }

    public function getButtonShortCodeAttribute(): string
    {
        return sprintf('[hook type=button id=%s][/hook]', $this->id);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(HookDownload::class, 'hook_id', 'id');
    }

    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')->withPivot(['is_main', 'term_type']);
    }
}
