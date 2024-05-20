<?php

namespace App\Modules\OKB\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\OKB\Database\factories\OKBTopicFactory;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Attachment\Contracts\HasAttachment as HasAttachmentContract;
use Illuminate\Support\Carbon;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property string $super_type_id
 * @property string $title
 * @property string $content
 * @property string $entity_type
 * @property int $entity_id
 * @property int $is_public
 * @property int $views
 * @property int $likes
 * @property json $likes_log
 * @property array $meta
 * @property null|Carbon $created_at
 * @property null|Carbon $updated_at
 * @property null|Carbon $deleted_at
 *
 * relations
 * @property OKBReply[]|HasMany $replies
 * @property User $creator
 * @property BaseModel $entity
 * @property SuperType $customType
 */
class OKBTopic extends BaseModel implements HasCoreMedia
{
    use SoftDeletes, InteractsWithCoreMedia, HasFactory;

    protected $table = 'okb_topics';

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean',
        'likes_log' => LikesLogCast::class,
        'meta' => 'array',
    ];

    public static function newFactory()
    {
        return OKBTopicFactory::new();
    }

    public function replies(): HasMany
    {
        return $this->hasMany(OKBReply::class, 'okb_topic_id');
    }

    public function getRepliesCountAttribute()
    {
        return $this->replies->count();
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
        $this->views++;
        $this->save();

        return $this;
    }

    public function reply(User $replier, string $content, ?Attachment $attachment = null): OKBReply
    {
        return OKBReply::new($this, $replier, $content, $attachment);
    }

    public function getModuleName(): string
    {
        return 'okb';
    }
}
