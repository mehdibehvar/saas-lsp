<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class CareerPath extends Model
{
    use SoftDeletes;

    public $table = 'lms_career_paths';

    protected $casts = [
        'notes' => 'array',
        'meta' => 'array',
    ];

    protected $guarded = [];

    /*Functions*/
    public function addAttachment()
    {

    }

    /*Relations*/
    public function careerPathItems(): HasMany
    {
        return $this->hasMany(CareerPathItem::class);
    }

    public function products(): HasManyThrough
    {
        return $this->HasManyThrough(Product::class, CareerPathItem::class, 'career_path_id', 'id', 'id', 'item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
