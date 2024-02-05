<?php

namespace App\Modules\Portfolio\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Brand\Entities\Brand;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends BaseModel
{
    use HasTerm, HasAttachment, SoftDeletes;

    public $table = 'portfolios';

    public $guarded = [];


    public function brand(): HasOne
    {
        return $this->hasOne(Brand::class);
    }

}
