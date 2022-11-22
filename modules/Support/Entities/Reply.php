<?php

namespace Modules\Support\Entities;

/*
 * TODO: Find classes:
 * use App\Modules\Product\Models\Attachment\Attachment;
 * use App\Modules\Product\Models\Attachment\HasAttachment;
 * */

use Exception;
use Illuminate\Http\UploadedFile;
use Modules\Support\Events\TopicReplied;
use Modules\Support\Events\TopicVerified;
use Modules\Support\Exceptions\ReplyException;
use Modules\Support\Exceptions\ReplyVerificationException;
use Modules\Support\Entities\Casts\Rate;
use Modules\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// TODO: Find App\Modules\Product\Models\Attachment\HasAttachment class.
// TODO: Find App\Services\User\ExtendedWpUser class.
// TODO: Find App\Exception\UnauthorizedAccessException class.
// TODO: Find App\Modules\Product\Models\Attachment\Attachment class.
// TODO: Find App\Modules\Product\Models\Attachment\Attachmentable contract class.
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
 *
 * TODO: causes method.
 */
class Reply extends Model
{
    public const MAX_HOURS_TO_EDIT = 24;
    public const UPDATED_AT = null;
    public const CREATED_AT = 'replied_at';

    //TODO: use HasAttachment;

    protected $guarded = [];
    protected $casts = [
        'rate' => Rate::class
    ];

    /**
     * @throws ReplyException
     *
     * TODO: Replace UploadedFile with App\Modules\Product\Models\Attachment\Attachment
     */
    public static function new(Topic $topic, User $replier, string $content, ?UploadedFile $attachment = null): Reply
    {
        if (!$topic->canGetReply()) {
            throw ReplyException::cannotBeAnswered();
        }
        $reply = new Reply();
        $reply->topic()->associate($topic);
        $reply->replier()->associate($replier);
        $reply->content = $content;
        if ($attachment instanceof UploadedFile) {
            $reply->save();
            $reply->attachments()->save($attachment);
        }

        event(new TopicReplied($reply, $replier));
        //$reply->causes('topic.replied', $reply);

        return $reply;
    }

    /**
     * @throws Exception
     */
    public function rate(User $rater, Rate $rate): Reply
    {
        // TODO: Replace Exception with UnauthorizedAccessException.
        if ($this->topic->creator->isNot($rater)) {
            throw new Exception('User does not access');
        }
        $this->rate = $rate;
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

        //$this->causes('reply.verified', $this);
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

    public function attachment_payload(): array
    {
        return [

        ];
    }

    public function scopeVerified(Builder $builder): Builder
    {
        return $builder->where('is_verified', true);
    }

    public function getUriAttribute(): string
    {
        return "/app/topics/{$this->topic->id}#reply-$this->id";
    }

    public function getUrlAttribute(): string
    {
        return url($this->uri);
    }

    public function getShortUrlAttribute(): string
    {
        return url("r/$this->id");
    }

    public function getSeenByTopicOwnerAttribute(): bool
    {
        if(is_null($this->topic->creator_last_seen_at))
            return false;

        if($this->replied_at->gt($this->topic->creator_last_seen_at))
            return false;

        return true;
    }

    public function isOwner(User $user)
    {
        return $user->id == $this->replier_id;
    }

    // ExtendedWpUser replaces with User.
    public function canEditBy(User $user): bool
    {
        return
            // if($user->can('administrator','copywriter','support_manager','super_mentor'))
            $user->hasRole('administrator') ||
            //  if($this->isOwner() && $user->is('teacher', 'mentor'))
            ($this->isOwner() && ($user->hasRole('teacher') || $user->hasRole('mentor'))) ||
            // if($this->isOwner() && $this->replied_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT)
            $this->isOwner() && $this->replied_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT;
    }
}
