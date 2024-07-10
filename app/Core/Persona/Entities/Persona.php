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

namespace App\Core\Persona\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Persona\Database\Factories\PersonaFactory;
use App\Core\Persona\Entities\Casts\PersonaAnswers;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

/**
 * @property string $name
 * @property string $public_name
 * @property string $image
 * @property string $description
 * @property json   $persona_answers
 * @property int    $is_active
 */
class Persona extends BaseModel implements HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use InteractsWithCoreMedia;

    protected $table = 'core_personas';

    protected $guarded = ['id'];

    protected $appends = [
        'storage_image',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'persona_answers' => PersonaAnswers::class,
    ];

    protected static function newFactory()
    {
        return PersonaFactory::new();
    }

    protected function storageImage(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $mediaAvatar = $this->getFirstMediaUrl(MediaCollectionEnum::IMAGE->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);
                if ($mediaAvatar) {
                    return $mediaAvatar;
                }
                return Storage::url($this->image ?? '');
            },
        );
    }
}
