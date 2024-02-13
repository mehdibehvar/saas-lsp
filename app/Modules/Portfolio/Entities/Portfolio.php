<?php

namespace App\Modules\Portfolio\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Brand\Entities\Brand;
use App\Core\Term\Entities\HasTerm;
use App\Models\BaseModel;
use App\Modules\Portfolio\Enums\PortfolioStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends BaseModel
{
    use HasTerm, HasAttachment, SoftDeletes;

    public $table = 'portfolios';

    public $guarded = [];

    public $casts = [
        'status' => PortfolioStatus::class,
        'start_date' => Carbon::class,
        'end_date' => Carbon::class,
        'progress_percent' => 'int',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
