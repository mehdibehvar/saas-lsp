<?php

namespace App\Modules\LMS\Faculty\Entities;

use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Models\BaseModel;
use App\Modules\LMS\Faculty\Enums\FacultyLevel;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductFaculty extends BaseModel
{
    public $table = 'lms_product_faculty';

    protected $guarded = [
        'id'
    ];

    protected $casts = [
        'level' => FacultyLevel::class,
        'type' => FacultyType::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
