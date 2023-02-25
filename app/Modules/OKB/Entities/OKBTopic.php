<?php

namespace App\Modules\OKB\Entities;

use App\Core\EntityCustomType\Entities\EntityCustomType;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Contracts\HasAttachment as HasAttachmentContract;
use App\Core\User\Entities\User;
use App\Modules\OKB\Database\factories\OKBTopicFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property string $custom_type_id
 * @property string $title
 * @property string $content
 * @property string $entity_type
 * @property int $entity_id
 * @property int $is_public
 * @property int $views
 * @property int $likes
 * @property json $likes_log
 * @property json $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 *
 * relations
 * @property OKBReply[]|\Illuminate\Database\Eloquent\Collection $replies
 * @property User $creator
 * @property Model $entity
 * @property EntityCustomType $customType
 */
class OKBTopic extends Model implements HasAttachmentContract
{
    use SoftDeletes, HasAttachment, HasFactory;

    protected $table = 'okb_topics';

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean',
        'likes_log' => LikesLogCast::class,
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
        return $this->belongsTo(EntityCustomType::class, 'custom_type_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function addViews(): self
    {
        $this->views++;
        $this->save();

        return $this;
    }

    public function reply(User $replier, string $content, ?Attachment $attachment = null): OKBReply
    {
        return OKBReply::new($this, $replier, $content, $attachment);
    }
}
