<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Entities;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MimeTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Services\MediaLibrary\MediaCustomRule;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CertificationTemplate extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;

    public $table = 'lms_certification_templates';

    protected $guarded = [
        'id'
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getMediaCustomRule(?MediaCollectionEnum $collectionEnum): ?MediaCustomRule
    {
        $size = config('product.certification_template.image.size');
        $mimeTypes = explode(',', config('product.certification_template.image.mime_types'));
        return new MediaCustomRule(
            size: $size,
            mimeTypes: $mimeTypes,
        );
    }
}
