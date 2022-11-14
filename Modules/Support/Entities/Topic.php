<?php

namespace Modules\Support\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\UploadedFile;
use Modules\Support\Enums\Subject;
use Modules\Support\Enums\TopicStatus;
use Modules\User\Entities\User;
use Illuminate\Support\Carbon;
use Services\User\UserService;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Support\Exceptions\ReplyException;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// TODO: Find App\Services\User\ExtendedWpUser class.
// TODO: Find App\Modules\Product\Models\Attachment\Attachment class.
// TODO: Find App\Modules\Product\Models\Product\ProductItem class.
// TODO: Find App\Modules\Product\Models\Product\Product class.
// TODO: Find App\Modules\Product\Models\Category\Term class.
// TODO: Find App\Modules\Product\Models\Attachment\HasAttachment class.
// TODO: Find App\Modules\Enrollment\Enrollment class.
// TODO: Find App\Services\Date\DateConverter class.
// TODO: Find App\Modules\Product\Models\Attachment\Attachmentable contract class.

/**
 * @property-read int $id
 * @property-read int $creator_id
 * @property-read int $category_id
 * @property-read Subject $subject
 * @property-read string $title
 * @property-read string $content
 * @property-read int $product_id
 * @property-read int $product_item_id
 * @property-read TopicStatus $status
 * @property-read int|null $second
 * @property-read int $views
 * @property-read int $votes_sum
 * @property-read int $reply_count
 * @property-read bool $is_anonymous
 * @property-read Carbon|null $updated_at
 * @property-read Carbon|null $deleted_at
 * @property-read int|null $deleted_by
 * @property-read Carbon $created_at
 * @property-read Carbon|null $closed_at
 * @property-read int|null $closed_by
 * @property-read Carbon|null $resolved_at
 * @property-read Carbon|null $resolved_by
 * @property-read Carbon|null $first_replied_at
 * @property-read Carbon|null $first_replied_by
 * @property-read Carbon|null $last_replied_at
 * @property-read Carbon|null $last_replied_by
 * @property-read Carbon|null $creator_last_seen_at
 *
 * relations
 * @property-read Reply[]|Collection $replies
 * @property-read User $creator
 * @property-read Term $category
 * @property-read Product $product
 * @property-read ProductItem $productItem
 * @property-read User|null $latestReplier
 *
 * TODO: causes method.
 */
class Topic extends Model
{
    use SoftDeletes;

    //TODO: use HasAttachment;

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

    /**
     * TODO: Replace UploadedFile with App\Modules\Product\Models\Attachment\Attachment
     */
    public static function new(User $user, string $title, string $content, Model $item, bool $isAnonymous, ?UploadedFile $attachment = null): self
    {
        $topic = new self;

        # TODO: this code dont check chapter enrollments
        // if (!$topic->canOpenTopic($item, $user))
        //     throw OpenTopicException::unauthorized();

        $topic->creator()->associate($user);
        $topic->title = $title;
        $topic->content = $content;
        $topic->category_id = 2;
        $topic->product_id = 2;
        $topic->model_type = \get_class($item);
        $topic->model_id = $item->getKey();
        $topic->status = TopicStatus::OPENED;
        $topic->is_anonymous = $isAnonymous;
        $topic->second = null;
        $topic->subject = Subject::QUESTION;
        $topic->created_at = Carbon::now();
        if ($attachment instanceof UploadedFile) {
            $topic->save();
            $topic->attachments()->save($attachment);
        }

        //$topic->causes('topic.opened', $topic);

        return $topic;
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'topic_id');
    }

    public function product()// : BelongsTo
    {
        //return $this->belongsTo(\App\Modules\Product\Models\Product\Product::class);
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

    public function attachment_payload(): array
    {
        return [

        ];
    }

    /**
     * @throws ReplyException
     *
     * TODO: Replace UploadedFile with App\Modules\Product\Models\Attachment\Attachment
     */
    public function reply(User $replier, string $content, ?UploadedFile $attachment = null): Reply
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

    public function getUriAttribute(): string
    {
        return "/app/topics/$this->id";
    }

    public function getUrlAttribute(): string
    {
        return url($this->uri);
    }

    public function getShortUrlAttribute(): string
    {
        return url("t/$this->id");
    }

    public function scopeAskedBy(Builder $query, User $user): Builder
    {
        return $query->where('creator_id', '=', $user->ID);
    }

    // TODO: check permissions for topics.
    private function canOpenTopic(ProductItem $productItem, User $user): bool
    {
        //return AuthService::isAdminUser() || Enrollment::haveAlreadyEnrolled($productItem->product, $user);
        return false;
    }

    public function isOwner(User $user)
    {
        return $user->id == $this->creator_id;
    }

    public function canEditBy(ExtendedWpUser $user): bool
    {
        $userIsTeacherOrMentor = $user->hasRole('teacher') || $user->hasRole('mentor');

        // if ($user->is('administrator', 'copywriter', 'support_manager', 'super_mentor'))
        return $user->hasRole('administrator') ||
            // if ($this->isOwner() && $user->is('teacher', 'mentor'))
            ($this->isOwner() && $userIsTeacherOrMentor) ||
            // if (($this->isOwner() || $user->is('teacher', 'mentor')) && $this->created_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT)
            (($this->isOwner() || $userIsTeacherOrMentor) && $this->created_at->diffInHours(Carbon::now()) < self::MAX_HOURS_TO_EDIT);
    }
}
