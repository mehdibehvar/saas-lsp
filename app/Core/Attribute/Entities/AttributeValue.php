<?php

namespace App\Core\Attribute\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttributeValue extends Model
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
