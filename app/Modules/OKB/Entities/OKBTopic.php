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

namespace App\Modules\OKB\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use App\Core\General\Services\Like\ValueObjects\LikesLogObject;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Entities\HasTerm;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\OKB\Database\factories\OKBTopicFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int            $id
 * @property int            $creator_id
 * @property string         $super_type_id
 * @property string         $title
 * @property string         $content
 * @property string         $entity_type
 * @property int            $entity_id
 * @property int            $is_public
 * @property int            $views
 * @property int            $likes
 * @property LikesLogObject $likes_log
 * @property array          $meta
 * @property null|Carbon    $created_at
 * @property null|Carbon    $updated_at
 * @property null|Carbon    $deleted_at
 *
 * relations
 * @property HasMany|OKBReply[] $replies
 * @property User               $creator
 * @property BaseModel          $entity
 * @property SuperType          $customType
 */
class OKBTopic extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use HasTerm;
    use InteractsWithCoreMedia;
    use HasAttachment;
    use SoftDeletes;
    use AppendsAttributesToArray;

    protected $table = 'okb_topics';

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean',
        'likes_log' => LikesLogCast::class,
        'meta'      => 'array',
    ];

    public function getAppendToArray(): array
    {
        return [
            'attachment',
        ];
    }

    public static function newFactory()
    {
        return OKBTopicFactory::new();
    }

    public function replies(): HasMany
    {
        return $this->hasMany(OKBReply::class, 'okb_topic_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function customType(): BelongsTo
    {
        return $this->belongsTo(SuperType::class, 'super_type_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function increaseViewsCountByOne(): self
    {
        ++$this->views;
        $this->save();

        return $this;
    }

    public function reply(User $replier, string $content): OKBReply
    {
        return OKBReply::new($this, $replier, $content);
    }

    public function getModuleName(): string
    {
        return 'okb';
    }

    protected function repliesCount(): Attribute
    {
        return Attribute::make(
            get: function (): int {
                return $this->replies->count();
            },
        );
    }

    protected function getAttachmentAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::SUPPORT);
    }

    protected function entityTitle(): Attribute
    {
        return new Attribute(
            get: function () {
                if (null === $this->entity) {
                    return 'نامشخص';
                }

                return $this->entity->title ?? ($this->entity->name_fa ?? ($this->entity->title_fa ?? 'نامشخص'));
            },
        );
    }
}
