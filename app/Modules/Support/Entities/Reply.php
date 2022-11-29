<?php

namespace Modules\Support\Entities;

use Core\Attachment\Entities\Attachment;
use Core\Attachment\Traits\HasAttachment;
use Exception;
use Modules\Support\Events\TopicReplied;
use Modules\Support\Events\TopicVerified;
use Modules\Support\Exceptions\ReplyException;
use Modules\Support\Exceptions\ReplyVerificationException;
use Modules\Support\Entities\Casts\Rate;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int id
 * @property int $replier_id
 * @property int $topic_id
 * @property string content
 * @property bool is_verified
 * @property Rate rate
 * @property-read int $votes_sum
 * @property Carbon|null deleted_at
 * @property Carbon replied_at
 *
 * relations
 * @property Topic $topic
 * @property-read User $replier
 */
class Reply extends Model
{
    use HasAttachment;

    public const MAX_HOURS_TO_EDIT = 24;

    public const UPDATED_AT = null;

    public const CREATED_AT = 'replied_at';

    protected $guarded = [];

    protected $casts = [
        'rate' => Rate::class,
    ];

    /**
     * @throws ReplyException
     */
    public static function new(Topic $topic, User $replier, string $content, ?Attachment $attachment = null): Reply
    {
        if (! $topic->canGetReply()) {
            throw ReplyException::cannotBeAnswered();
        }
        $reply = new Reply;
        $reply->topic()->associate($topic);
        $reply->replier()->associate($replier);
        $reply->content = $content;
        if ($attachment) {
            $reply->attachments()->save($attachment);
        }
        $reply->save();

        event(new TopicReplied($reply, $replier));

        return $reply;
    }

    /**
     * @throws Exception
     */
    public function rate(User $rater, Rate $rate): Reply
    {
        if ($this->topic->creator->isNot($rater)) {
            throw ReplyException::connotBeReate();
        }
        $this->rate = $rate;
        $this->save();

        return $this;
    }

    /**
     * @throws ReplyVerificationException
     */
    public function verify(): Reply
    {
        if ($this->topic->replies()->verified()->exists()) {
            throw ReplyVerificationException::alreadyVerified();
        }
        $this->is_verified = true;
        $this->save();

        event(new TopicVerified($this, $this->replier));

        return $this;
    }

    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replier_id');
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function isVerified(): bool
    {
        return $this->is_verified;
    }

    public function scopeVerified(Builder $builder): Builder
    {
        return $builder->where('is_verified', true);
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

    public function isOwner(User $user)
    {
        return $user->id == $this->replier_id;
    }

    public function canEditBy(User $user): bool
    {
        return $user->hasRole('administrator') ||
            ($this->isOwner() && ($user->hasRole('teacher') || $user->hasRole('mentor'))) ||
            $this->isOwner() && $this->replied_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT;
    }
}
