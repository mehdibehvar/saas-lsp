<?php

namespace App\Core\Attribute\Entities;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttributeValue extends BaseModel
{
    use SoftDeletes, HasFactory;

    protected $table = 'core_attribute_values';
    protected $perPage = 20;
    protected $guarded = [];

    public function filter(): BelongsTo
    {
        return $this->belongsTo(Attribute::class);
    }
}
