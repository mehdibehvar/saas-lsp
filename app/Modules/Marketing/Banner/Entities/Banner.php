<?php

namespace App\Modules\Marketing\Banner\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Modules\Marketing\Banner\Database\factories\BannerFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * @property-read int $id
 *
 * @property string $slug
 * @property string $title
 * @property string $image
 * @property string $url
 * @property int $width
 * @property int $height
 * @property boolean $is_active
 * @property \Illuminate\Support\Carbon $starts_at
 * @property \Illuminate\Support\Carbon $ends_at
 * @property string $meta
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Banner extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'marketing_banners';

    protected $fillable = [
        'title',
        'slug',
        'url',
        'image',
        'height',
        'width',
        'starts_at',
        'ends_at',
        'is_active',
        'created_at',
        'updated_at',
    ];

    protected $casts = [];

    protected static function newFactory(): BannerFactory
    {
        return BannerFactory::new();
    }

    public function getImageDownloadLinkAttribute()
    {
        return Storage::url($this->attributes['image']);
    }
}
