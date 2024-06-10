<?php

namespace App\Core\GalleryImage\Entities;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Media\Entities\Contracts\MediaEntityContract;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class GalleryImage extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;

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

//    public function getModuleName(): string
//    {
//        return 'galleryimage';
//    }
}
