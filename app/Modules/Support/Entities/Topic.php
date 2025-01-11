<?php

declare (strict_types = 1);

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

namespace App\Modules\Support\Entities;

use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Services\Like\Casts\LikesLogCast;
use App\Core\General\Services\Like\ValueObjects\LikesLogObject;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Traits\AppendsAttributesToArray;
use App\Modules\Support\Database\Factories\TopicFactory;
use App\Modules\Support\Enums\TopicSection;
use App\Modules\Support\Enums\TopicStatus;
use App\Modules\Support\Utility\TopicUtility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property int             $id
 * @property int             $creator_id
 * @property int             $community_id
 * @property TopicSection    $section
 * @property bool            $hide_in_community
 * @property string          $title
 * @property string          $slug
 * @property string          $content
 * @property string          $entity_type
 * @property int             $entity_id
 * @property TopicStatus     $status
 * @property null|int        $second
 * @property int             $views
 * @property int             $likes
 * @property LikesLogObject  $likes_log
 * @property int             $reply_count
 * @property bool            $is_anonymous
 * @property null|Carbon     $updated_at
 * @property null|Carbon     $deleted_at
 * @property null|int        $deleted_by
 * @property Carbon          $created_at
 * @property null|Carbon     $closed_at
 * @property null|int        $closed_by
 * @property null|Carbon     $resolved_at
 * @property null|int        $resolved_by
 * @property null|Carbon     $first_replied_at
 * @property null|Carbon     $first_replied_by
 * @property null|Carbon     $last_replied_at
 * @property null|Carbon     $last_replied_by
 * @property null|Carbon     $creator_last_seen_at
 * @property string          $uri
 *                                                 relations
 * @property HasMany|Reply[] $replies
 * @property User            $resolver
 * @property User            $creator
 * @property Community       $community
 * @property null|User       $lastReplier
 * @property null|User       $firstReplier
 * @property null|User       $deleteByUser
 * @property BaseModel       $entity
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Topic extends BaseModel implements HasCoreMedia
{
    use HasFactory;
    use SoftDeletes;
    use InteractsWithCoreMedia;
    use AppendsAttributesToArray;
    use HasAttachment;

    protected $table = 'support_topics';

    protected $guarded = ['id'];

    protected $casts = [
        'status'            => TopicStatus::class,
        'hide_in_community' => 'boolean',
        'is_anonymous'      => 'boolean',
        'section'           => TopicSection::class,
        'likes_log'         => LikesLogCast::class,
    ];

    protected $dates = [
        'closed_at', 'resolved_at', 'first_replied_at', 'last_replied_at',
    ];

    public function getAppendToArray(): array
    {
        return [
            'attachment',
        ];
    }

    // Attributes
    public function getUriAttribute()
    {
        return sprintf('/%s/%s', $this->id, $this->attributes['slug']);
    }

    public function resolve($reply): self
    {
        if ($this->status->isResolved()) {
            return $this;
        }

        $this->status      = TopicStatus::RESOLVED;
        $this->resolved_at = Carbon::now();
        $this->resolved_by = $reply->replier_id;

        return $this;
    }

    public function close(?User $user = null): self
    {
        if ($this->status->isClosed()) {
            return $this;
        }

        $this->status    = TopicStatus::CLOSED;
        $this->closed_by = $user->id ?? null;
        $this->closed_at = Carbon::now();

        return $this;
    }

    public function markAsReplied(Reply $reply): self
    {
        $this->status = $reply->replier->is($this->creator) ? TopicStatus::OWNER_REPLIED : TopicStatus::OTHERS_REPLIED;
        if (null === $this->first_replied_by && $this->creator->isNot($reply->replier)) {
            $this->first_replied_by = $reply->replier_id;
            $this->first_replied_at = $reply->replied_at;
        }
        ++$this->reply_count;
        $this->last_replied_at = Carbon::now();
        $this->last_replied_by = $reply->replier_id;

        return $this;
    }

    public function addViews(): self
    {
        ++$this->views;

        return $this;
    }

    public function updateCreatorLastSeen(): self
    {
        $this->creator_last_seen_at = Carbon::now();
        $this->save();

        return $this;
    }

    public function reply(User $replier, string $content, ?Attachment $attachment = null, ?string $uniqueId = null): Reply
    {
        $reply = Reply::new($this, $replier, $content, $attachment);
        if ($uniqueId) {
            $mediaService = resolve(MediaService::class);
            $mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $uniqueId,
                entityId: $reply->id,
                entityType: 'support_replies'
            ));
        }

        return $reply;
    }

    // Relations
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

    public function firstReplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'first_replied_by');
    }

    public function deleteByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    // Scopes
    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false): Builder
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query
            ->where(static function (Builder $query) use ($searchKey, $inClient): void {
                $query
                    ->when(!$inClient, static function (Builder $query) use ($searchKey): void {
                        $query->orWhere('id', '=', $searchKey);
                    })
                    ->orWhere('title', 'LIKE', "%{$searchKey}%")
                    ->orWhere('slug', 'LIKE', "%{$searchKey}%")
                ;
            })
        ;
    }

    public function entityRouteData(): Attribute
    {
        return Attribute::make(
            get: fn () => TopicUtility::getEntityRouteData($this)
        );
    }

    protected function content(): Attribute
    {
        return Attribute::make(
            get: fn(string $value) => html_anti_xss($value),
        );
    }

    protected function getAttachmentAttribute(): array
    {
        return MediaTransformUtility::handle($this, MediaCollectionEnum::SUPPORT);
    }

    protected static function newFactory()
    {
        return TopicFactory::new();
    }

    public function getOwnerId(): ?int
    {
        return $this->creator_id;
    }
}
