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

namespace App\Core\User\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Enums\ResumeLevel;
use App\Core\User\Enums\ResumeStatus;
use App\Core\User\Enums\ResumeType;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int          $id
 * @property int          $user_id
 * @property ResumeType   $type
 * @property ResumeLevel  $level
 * @property string       $target
 * @property ResumeStatus $status
 * @property string       $avatar_url
 * @property string       $banner_url
 * @property string       $full_name
 * @property string       $position
 * @property string       $description
 * @property string       $short_description
 * @property int          $score
 * @property array        $experiences
 * @property array        $languages
 * @property array        $education
 * @property array        $skills
 * @property array        $courses
 * @property array        $certifications
 * @property array        $portfolio
 * @property array        $contact_info
 * @property array        $social_info
 * @property Carbon       $created_at
 * @property Carbon       $updated_at
 */
class Resume extends BaseModel implements HasCoreMedia
{
    use InteractsWithCoreMedia;
    use AppendsAttributesToArray;
    use HasAttachment;

    public $table = 'user_resumes';

    public $guarded = [
        'id',
    ];

    public array $protectedFields = [
        'avatar_url',
        'banner_url',
        'full_name',
        'education',
        'contact_info',
        'description',
    ];

    protected $casts = [
        'type'           => ResumeType::class,
        'level'          => ResumeLevel::class,
        'status'         => ResumeStatus::class,
        'experiences'    => 'array',
        'languages'      => 'array',
        'education'      => 'array',
        'skills'         => 'array',
        'courses'        => 'array',
        'certifications' => 'array',
        'portfolio'      => 'array',
        'contact_info'   => 'array',
        'social_info'    => 'array',
    ];

    public function getAppendToArray(): array
    {
        return [
            'avatar',
            'banner',
        ];
    }

    public static function findByUserId(int $id): ?self
    {
        return self::query()->where('user_id', $id)->first();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mobile(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->contact_info['mobile'] ?? null;
            }
        );
    }

    public function landlineNumber(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->contact_info['landlineNumber'] ?? null;
            }
        );
    }

    public function email(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->contact_info['email'] ?? null;
            }
        );
    }

    public function address(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->contact_info['address'] ?? null;
            }
        );
    }

    public function whatsapp(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['whatsapp'] ?? null;
            }
        );
    }

    public function telegram(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['telegram'] ?? null;
            }
        );
    }

    public function github(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['github'] ?? null;
            }
        );
    }

    public function dribble(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['dribble'] ?? null;
            }
        );
    }

    public function gitlab(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['gitlab'] ?? null;
            }
        );
    }

    public function linkedin(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['linkedin'] ?? null;
            }
        );
    }

    public function x(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['x'] ?? null;
            }
        );
    }

    public function instagram(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['instagram'] ?? null;
            }
        );
    }

    public function website(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                return $this->social_info['website'] ?? null;
            }
        );
    }

    public function getAvatarAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE);
    }

    public function getBannerAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::BANNER, MediaTransformTypeEnum::IMAGE);
    }
}
