<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\CMS\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\DatesInFa;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Persona\Entities\Persona;
use App\Core\ShortLink\Entities\ShortLink;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\CMS\Database\Factories\HooksFactory;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Hook extends BaseModel implements HasCoreMedia
{
    use AppendsAttributesToArray;
    use DatesInFa;
    use HasAttachment;
    use HasFactory;
    use HasTerm;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    protected $guarded = [];

    protected $table = 'cms_hooks';

    protected $casts = [
        'status' => HookStatus::class,
        'fields' => 'array',
        'views'  => 'int',
    ];

    public function getAppendToArray(): array
    {
        return [
            'banner',
            'file'
        ];
    }

    protected $appends = [
        'form_short_code',
        'inline_short_code',
        'button_short_code',
    ];

    public function getMainCategoryAttribute()
    {
        return $this->terms->where('pivot.is_main', true)->first() ?? null;
    }

    public function getBannerDownloadLinkAttribute(): string
    {
        return $this->banner['url'] ?? '';
    }

    public function getFileDownloadLinkAttribute(): string
    {
        return $this->file['url'] ?? '';
    }

    public function getFileDownloadCountAttribute(): int
    {
        return (int) $this->downloads()->sum('count');
    }

    public function getDownloadLogsCountAttribute(): int
    {
        return $this->downloads()->count();
    }

    public function getFormShortCodeAttribute(): string
    {
        return \sprintf('[hook type=form id=%s][/hook]', $this->id);
    }

    public function getInlineShortCodeAttribute(): string
    {
        return \sprintf('[hook type=inline id=%s][/hook]', $this->id);
    }

    public function getButtonShortCodeAttribute(): string
    {
        return \sprintf('[hook type=button id=%s][/hook]', $this->id);
    }

    public function addView(int $value): self
    {
        $this->views += $value;

        return $this;
    }

    public function shortLinks(): HasMany
    {
        return $this
            ->hasMany(ShortLink::class, 'entity_id', 'id')
            ->where('entity_type', 'cms_hooks')
        ;
    }

    public function landingShortUrl(): HasOne
    {
        return $this->hasOne(ShortLink::class, 'short_url', 'landing_short_url');
    }

    public function downloadShortUrl(): HasOne
    {
        return $this->hasOne(ShortLink::class, 'short_url', 'download_short_url');
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(HookDownload::class, 'hook_id', 'id');
    }

    public function persona(): HasOne
    {
        return $this->hasOne(Persona::class, 'id', 'persona_ids');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('title_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('title_fa', 'LIKE', "%{$searchKey}%")
                    ->orWhere('short_description', 'LIKE', "%{$searchKey}%")
                    ->orWhere('description', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }

    public function getModuleName(): string
    {
        return 'cms';
    }

    protected function getFileAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::ATTACHMENT);
    }

    protected function getBannerAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE);
    }

    protected static function newFactory()
    {
        return HooksFactory::new();
    }
}
