<?php

namespace App\Core\Brand\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends BaseModel
{
    use HasFactory, HasAttachment, SoftDeletes;

    protected $table = 'core_brands';
    protected $guarded = [];

    public function contactInfos(): HasMany
    {
        return $this->hasMany(BrandContactInfo::class);
    }
}
