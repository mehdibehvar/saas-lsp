<?php

namespace Modules\Support\Entities;

use Core\Attachment\Entities\Attachment;
use Core\Contracts\HasAttachment as HasAttachmentContract;
use Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Core\Attachment\Traits\HasAttachment;
use Modules\Product\Entities\Product;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;
use Modules\Support\Events\TopicOpened;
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
 * @property int $product_id
 * @property int $product_item_id
 * @property TopicStatus $status
 * @property int|null $second
 * @property int $views
 * @property int $votes_sum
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
 * @property Term $category
 * @property Product $product
 * @property ProductItem $productItem
 * @property User|null $latestReplier
 */
class Topic extends Model implements HasAttachmentContract
{
    use SoftDeletes, HasAttachment;

    public const MAX_HOURS_TO_EDIT = 24;

    protected $guarded = [];

    protected $casts = [
        'status' => TopicStatus::class,
        'is_anonymous' => 'boolean',
        'subject' => Subject::class,
    ];

    protected $dates = [
        'closed_at', 'resolved_at', 'first_replied_at', 'last_replied_at',
    ];

    public $timestamps = false;

    public static function new(User $user, string $title, string $content, Model $entity, bool $isAnonymous, ?Attachment $attachment = null): self
    {
        $topic = new self;

        if (! $topic->canOpenTopic($entity, $user)) {
            throw OpenTopicException::unauthorized();
        }

        $topic->creator()->associate($user);
        $topic->entity()->associate($entity);

        $topic->title = $title;
        $topic->content = $content;
        $topic->product_id = $item->product_id;
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = $isAnonymous;
        $topic->second = null;
        $topic->subject = Subject::QUESTION;
        $topic->created_at = Carbon::now();
        $topic->save();

        if ($attachment instanceof Attachment) {
            $topic->attachments()->save($attachment);
        }

        event(new TopicOpened($topic, $user));

        return $topic;
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'topic_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function item(): MorphTo
    {
        return $this->morphTo('model');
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

    public function canGetReply(): bool
    {
        $user = UserService::user();
        $alwaysCan = $user->hasRole('teacher') || $user->hasRole('mentor');

        return $alwaysCan || ($this->status->isNot(TopicStatus::CLOSED) && $this->status->isNot(TopicStatus::RESOLVED));
    }

    public function isResolved(): bool
    {
        return $this->status->is(TopicStatus::RESOLVED);
    }

    public function isClosed(): bool
    {
        return $this->status->is(TopicStatus::CLOSED);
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

    public function getFormattedCreatedAtAttribute(): string
    {
        return to_persian_date($this->created_at);
    }

    public function getModifiedAtAttribute(): Carbon
    {
        return new Carbon(max($this->created_at, $this->last_replied_at));
    }

    public function getFormattedModifiedAtAttribute(): string
    {
        return to_persian_date(max($this->created_at, $this->last_replied_at));
    }

    /**
     * @throws ReplyException
     *
     */
    public function reply(User $replier, string $content, ?Attachment $attachment = null): Reply
    {
        return Reply::new($this, $replier, $content, $attachment);
    }

    public function resolve(): self
    {
        $this->status = TopicStatus::RESOLVED;
        $this->resolved_at = Carbon::now();

        return $this;
    }

    public function close(): self
    {
        $this->status = TopicStatus::CLOSED;
        $latestReply = $this->replies()->latest()->get();
        if ($latestReply instanceof Reply) {
            $this->closed_by = $latestReply->replier_id;
        }
        $this->closed_at = Carbon::now();

        return $this;
    }

    public function getIsQuestionAttribute(): string
    {
        return $this->subject == Subject::QUESTION;
    }

    public function getIsTipAttribute(): string
    {
        return $this->subject == Subject::TIP;
    }

    public function scopeAskedBy(Builder $query, User $user): Builder
    {
        return $query->where('creator_id', '=', $user->ID);
    }

    // TODO: check permissions for topics.
    private function canOpenTopic(ProductItem $productItem, User $user): bool
    {
        //return AuthenticationService::isAdminUser() || Enrollment::haveAlreadyEnrolled($productItem->product, $user);
        return false;
    }

    public function isOwner(User $user)
    {
        return $user->id == $this->creator_id;
    }

    public function canEditBy(User $user): bool
    {
        $userIsTeacherOrMentor = $user->hasRole('teacher') || $user->hasRole('mentor');

        return $user->hasRole('administrator') ||
            ($this->isOwner() && $userIsTeacherOrMentor) ||
            (($this->isOwner() || $userIsTeacherOrMentor) && $this->created_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT);
    }

    public function attachmentPayload(): array
    {
        // TODO: Implement attachmentPayload() method.
        return [];
    }
}
