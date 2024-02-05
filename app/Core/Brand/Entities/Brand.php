<?php

namespace App\Core\Brand\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Country;
use App\Core\Location\Entities\Province;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends BaseModel
{
    use HasFactory, HasAttachment, SoftDeletes;

    protected $table = 'core_brands';
    protected $guarded = [];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }
}
