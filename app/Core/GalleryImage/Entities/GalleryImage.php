<?php

namespace App\Core\GalleryImage\Entities;

use App\Core\Attachment\Entities\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class GalleryImage extends Model
{
    use HasFactory;

    protected $table = 'core_gallery_images';
    protected $perPage = 20;
    protected $guarded = [];
    protected $with = ['attachment'];

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    public function attachment(): HasOne
    {
        return $this->hasOne(Attachment::class,'id','attachment_id');
    }
}
