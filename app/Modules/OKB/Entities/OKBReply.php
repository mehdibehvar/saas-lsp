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
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\OKB\Database\factories\OKBReplyFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int id
 * @property int $replier_id
 * @property int $okb_topic_id
 * @property string content
 * @property int            $likes
 * @property LikesLogObject $likesLog
 * @property null|Carbon    $created_at
 * @property null|Carbon    $updated_at
 * @property null|Carbon deleted_at
 *
 * relations
 * @property OKBTopic $topic
 * @property User     $replier
 */
class OKBReply extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use InteractsWithCoreMedia;
    use HasAttachment;
    use AppendsAttributesToArray;

    protected $table = 'okb_replies';

    protected $guarded = ['id'];

    protected $casts = [
        'likes_log' => LikesLogCast::class,
    ];

    public function getAppendToArray(): array
    {
        return [
            'attachment'
        ];
    }

    public static function newFactory()
    {
        return OKBReplyFactory::new();
    }

    public static function new(OKBTopic $topic, User $replier, string $content): self
    {
        $reply          = new self();
        $reply->content = $content;
        $reply->topic()->associate($topic);
        $reply->replier()->associate($replier);
        $reply->save();

        return $reply;
    }

    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replier_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(OKBTopic::class, 'okb_topic_id');
    }

    public function isCreatedBy(User $user): bool
    {
        return $user->id === $this->replier_id;
    }

    protected function getAttachmentAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::SUPPORT);
    }

    //    public function getModuleName(): string
    //    {
    //        return 'okb';
    //    }
}
