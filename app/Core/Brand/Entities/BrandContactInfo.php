<?php

namespace App\Core\Brand\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BrandContactInfo extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'core_brand_contact_infos';

    protected $guarded = [];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
