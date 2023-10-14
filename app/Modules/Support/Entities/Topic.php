<?php

namespace App\Modules\Support\Entities;

use App\Core\General\Services\Like\ValueObjects\LikesLogObject;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Model;
use App\Modules\Support\Enums\TopicStatus;
use App\Modules\Support\Enums\TopicSection;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Modules\Support\Database\Factories\TopicFactory;
use App\Core\Attachment\Contracts\HasAttachment as HasAttachmentContract;
use Cviebrock\EloquentSluggable\Sluggable;

/**
 * @property-read int $id
 * @property int $creator_id
 * @property int $community_id
 * @property TopicSection $section
 * @property boolean $hide_in_community
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property string $entity_type
 * @property int $entity_id
 * @property TopicStatus $status
 * @property int|null $second
 * @property int $views
 * @property int $likes
 * @property LikesLogObject $likes_log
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
 * @property string $uri
 * relations
 * @property-read Reply[]|HasMany $replies
 * @property-read User $resolver
 * @property-read User $creator
 * @property-read Community $community
 * @property-read User|null $last_replier
 * @property-read Model $entity
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Topic extends Model implements HasAttachmentContract
{
    use SoftDeletes, HasAttachment, HasFactory, Sluggable;

    protected $table = 'support_topics';

    protected $guarded = ['id'];

    protected $casts = [
        'status' => TopicStatus::class,
        'hide_in_community' => 'boolean',
        'is_anonymous' => 'boolean',
        'section' => TopicSection::class,
        'likes_log' => LikesLogCast::class,
    ];

    protected $dates = [
        'closed_at', 'resolved_at', 'first_replied_at', 'last_replied_at',
    ];

    protected static function newFactory()
    {
        return TopicFactory::new();
    }

    /*Attributes*/
    public function getUriAttribute()
    {
        return sprintf("/%s/%s", $this->id, $this->attributes['slug']);
    }

    /*Functions*/
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function resolve($reply): self
    {
        if ($this->status->isResolved()) {
            return $this;
        }

        $this->status = TopicStatus::RESOLVED;
        $this->resolved_at = Carbon::now();
        $this->resolved_by = $reply->replier_id;

        return $this;
    }

    public function close($user): self
    {
        if ($this->status->isClosed()) {
            return $this;
        }

        $this->status = TopicStatus::CLOSED;
        $this->closed_by = $user->id;
        $this->closed_at = Carbon::now();

        return $this;
    }

    public function markAsReplied(Reply $reply): self
    {
        $this->status = $reply->replier->is($this->creator) ? TopicStatus::OWNER_REPLIED : TopicStatus::OTHERS_REPLIED;
        if (is_null($this->first_replied_by) && $this->creator->isNot($reply->replier)) {
            $this->first_replied_by = $reply->replier_id;
            $this->first_replied_at = $reply->replied_at;
        }
        $this->reply_count++;
        $this->last_replied_at = Carbon::now();
        $this->last_replied_by = $reply->replier_id;

        return $this;
    }

    public function addViews(): self
    {
        $this->views++;

        return $this;
    }

    public function updateCreatorLastSeen(): self
    {
        $this->creator_last_seen_at = Carbon::now();
        $this->save();

        return $this;
    }

    public function reply(User $replier, string $content, ?Attachment $attachment = null): Reply
    {
        return Reply::new($this, $replier, $content, $attachment);
    }

    /*Scopes*/

    /*Relations*/
    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class, 'topic_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class, 'community_id');
    }

    public function entity(): MorphTo
    {
        return $this->morphTo('entity');
    }

    public function lastReplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_replied_by');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false): Builder
    {
        if (!$searchKey) {
            return $query;
        }

        return $query
            ->when(!$inClient, function (Builder $query) use ($searchKey) {
                $query->where('id', '=', $searchKey);
            })
            ->orWhere('title', 'LIKE', "%$searchKey%")
            ->orWhere('content', 'LIKE', "%$searchKey%");
    }
}
