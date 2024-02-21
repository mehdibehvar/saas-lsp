<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Brand\Entities;

use App\Core\Brand\Enums\ContactInfoType;
use App\Models\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int             $id
 * @property ContactInfoType $type
 * @property string          $title
 * @property string          $description
 * @property string          $url
 * @property string          $username
 * @property int             $order
 * @property int             $brand_id
 * @property Carbon          $created_at
 * @property Carbon          $updated_at
 * */
class BrandContactInfo extends BaseModel
{
    use HasFactory;
    use SoftDeletes;

    public $casts = [
        'type' => ContactInfoType::class,
    ];

    protected $table = 'core_brand_contact_infos';

    protected $guarded = [
        'id',
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
}
