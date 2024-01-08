<?php

namespace App\Core\Location\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Province extends BaseModel
{
    use HasFactory;
    protected $table = 'location_provinces';
    public $timestamps = false;
    protected $perPage = 20;
    protected $guarded = [];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }
}
