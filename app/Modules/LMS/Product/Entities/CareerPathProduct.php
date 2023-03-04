<?php

namespace App\Modules\LMS\Product\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Contracts\Entities\EntityMetadata;
use App\Core\General\Contracts\Entities\EntityHasMetadataTrait;

class CareerPathProduct extends Model
{
    use EntityHasMetadataTrait;

    public $table = 'lms_career_path_products';

    protected $guarded = [];

    public function metadata(): \App\Core\General\Contracts\Entities\EntityMetadata {
        return new EntityMetadata('Career path product', 'مسیر شغلی محصول');
	}

    public function product(): HasOne
    {
        return $this->hasOne(Product::class);
    }

    public function careerPath(): BelongsTo
    {
        return $this->belongsTo(CareerPath::class);
    }

}
