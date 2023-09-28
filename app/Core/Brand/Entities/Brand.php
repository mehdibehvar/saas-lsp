<?php

namespace App\Core\Brand\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Location\Entities\City;
use App\Core\Location\Entities\Country;
use App\Core\Location\Entities\Province;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Brand extends Model
{
    use HasFactory, HasAttachment;

    protected $table = 'core_brands';
    protected $perPage = 20;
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
