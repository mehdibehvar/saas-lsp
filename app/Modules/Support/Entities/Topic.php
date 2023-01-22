<?php

namespace Modules\Support\Entities;

use Core\Attachment\Entities\Attachment;
use Core\Contracts\HasAttachment as HasAttachmentContract;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Core\Attachment\Traits\HasAttachment;
use App\Services\Like\Casts\LikesLogCast;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;
use Illuminate\Support\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Support\Exceptions\ReplyException;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property Subject $subject
 * @property string $title
 * @property string $content
 * @property string $entity_type
 * @property int $entity_id
 * @property TopicStatus $status
 * @property int|null $second
 * @property int $views
 * @property int $likes
 * @property json $likes_log
 * @property int $reply_count
 * @property bool $is_anonymous
 * @property Carbon|null $updated_at
 * @property Carbon|null $deleted_at
 * @property int|null $deleted_by
 * @property Carbon $created_at
 * @property Carbon|null $closed_at
 * @property int|null $closed_by
 * @property Carbon|null $resolved_at
 * @property Carbon|null $resolved_by
 * @property Carbon|null $first_replied_at
 * @property Carbon|null $first_replied_by
 * @property Carbon|null $last_replied_at
 * @property Carbon|null $last_replied_by
 * @property Carbon|null $creator_last_seen_at
 *
 * relations
 * @property Reply[]|Collection $replies
 * @property User $creator
 * @property User|null $latestReplier
 * @property Model $entity
 */
class Topic extends Model implements HasAttachmentContract
{
    use SoftDeletes, HasAttachment;

    protected $guarded = ['id'];

    protected $casts = [
        'status' => TopicStatus::class,
        'is_anonymous' => 'boolean',
        'subject' => Subject::class,
        'likes_log' => LikesLogCast::class,
    ];

    protected $dates = [
        'closed_at', 'resolved_at', 'first_replied_at', 'last_replied_at',
    ];

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'topic_id');
    }

    public function getRepliesCountAttribute()
    {
        return $this->replies->count();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function last_replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_replied_by');
    }

    public function markAsReplied(Reply $reply): self
    {
        $this->status = $reply->replier->is($this->creator) ? TopicStatus::OWNER_REPLIED : TopicStatus::OTHERS_REPLIED;
        $this->updated_at = $reply->replied_at;
        if (is_null($this->first_replied_by) && $this->creator->isNot($reply->replier)) {
            $this->first_replied_by = $reply->replier_id;
            $this->first_replied_at = $reply->replied_at;
        }
        $this->reply_count++;
        $this->last_replied_at = Carbon::now();
        $this->last_replied_by = $reply->replier_id;

        return $this;
    }

    public function toggleSubject(): self
    {
        $this->subject = ($this->subject == Subject::TIP) ? Subject::QUESTION : Subject::TIP;
        $this->save();

        return $this;
    }

    public function addViews(): self
    {
        $this->views++;
        $this->save();

        return $this;
    }

    public function updateCreatorLastSeen(): self
    {
        $this->creator_last_seen_at = Carbon::now();
        $this->save();

        return $this;
    }

    public function isResolved(): bool
    {
        return $this->status->is(TopicStatus::RESOLVED);
    }

    public function isClosed(): bool
    {
        return $this->status->is(TopicStatus::CLOSED);
    }

    public function reply(User $replier, string $content, ?Attachment $attachment = null): Reply
    {
        return Reply::new($this, $replier, $content, $attachment);
    }

    public function resolve($reply): self
    {
        $this->status = TopicStatus::RESOLVED;
        $this->resolved_at = Carbon::now();
        $this->resolved_by = $reply->replier_id;

        return $this;
    }

    public function close($user): self
    {
        $this->status = TopicStatus::CLOSED;
        $this->closed_by = $user->id;
        $this->closed_at = Carbon::now();

        return $this;
    }
}
