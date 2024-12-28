<?php

namespace App\Modules\Support\Entities;

use App\Core\Attachment\Entities\Attachment;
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
use App\Modules\Support\Database\Factories\ReplyFactory;
use App\Modules\Support\Events\ReplyCreated;
use App\Modules\Support\Events\TopicVerified;
use App\Modules\Support\Exceptions\ReplyVerificationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $g
 * @property int $topic_id
 * @property int $replier_id
 * @property string $content
 * @property bool $is_verified
 * @property int $likes
 * @property LikesLogObject $likes_log
 * @property Carbon|null $deleted_at
 * @property Carbon $replied_at
 *
 * relations
 * @property Topic $topic
 * @property-read User $replier
 */
class Reply extends BaseModel implements HasCoreMedia
{
    use HasAttachment, HasFactory, InteractsWithCoreMedia, AppendsAttributesToArray;

    public const MAX_HOURS_TO_EDIT = 24;

    protected $table = 'support_replies';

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

    public static function new(Topic $topic, User $replier, string $content, ?Attachment $attachment = null): Reply
    {
        $reply = new Reply;
        $reply->content = $content;
        $reply->topic()->associate($topic);
        $reply->replier_id = $replier->id;
//        $reply->replier()->associate($replier);
        $reply->save();
        if ($attachment) {
            $reply->attachments()->save($attachment);
        }

        event(new ReplyCreated($reply->topic, $reply, $replier));
        return $reply;
    }

    protected static function newFactory()
    {
        return ReplyFactory::new();
    }

    /**
     * @throws ReplyVerificationException
     */
    public function verify(): Reply
    {
        if ($this->topic->replies()->verified()->exists()) {
            throw ReplyVerificationException::alreadyVerified();
        }
        $this->is_verified = 1;
        $this->save();

        event(new TopicVerified($this->topic, $this, $this->replier));

        return $this;
    }

    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replier_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function isVerified(): bool
    {
        return $this->is_verified;
    }

    public function scopeVerified(Builder $builder): Builder
    {
        return $builder->where('is_verified', true);
    }

    public function isOwner(User $user): bool
    {
        return $user->id == $this->replier_id;
    }

    public function canEditBy(User $user): bool
    {
        if ($user->hasRole('administrator')) {
            return true;
        }
        if (!$this->isOwner($user)) {
            return false;
        }
        if ($user->hasRole('teacher') || $user->hasRole('mentor')) {
            return true;
        }
        if ($this->replied_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT) {
            return true;
        }
        return false;
    }

    public function getSeenByTopicOwnerAttribute(): bool
    {
        if (is_null($this->topic->creator_last_seen_at)) {
            return false;
        }

        if ($this->replied_at->gt($this->topic->creator_last_seen_at)) {
            return false;
        }

        return true;
    }

    protected function getAttachmentAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::SUPPORT);
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => html_anti_xss($value),
        );
    }

    public function getOwnerId(): ?int
    {
        return $this->replier_id;
    }
}
