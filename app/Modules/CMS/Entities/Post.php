<?php

declare(strict_types = 1);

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

namespace App\Modules\CMS\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Comment\Entities\Comment;
use App\Core\Comment\Enums\CommentStatus;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\General\Utilities\StringUtility;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaConversionEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Term\Entities\HasTerm;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\CMS\Database\factories\PostFactory;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Qirolab\Laravel\Reactions\Contracts\ReactableInterface;
use Qirolab\Laravel\Reactions\Traits\Reactable;

/**
 * @property int        $id
 * @property string     $slug
 * @property string     $wp_slug
 * @property string     $type
 * @property int        $creator_id
 * @property int        $author_id
 * @property int        $title
 * @property string     $content
 * @property string     $thumbnail
 * @property array      $seo
 * @property array      $meta
 * @property array      $properties
 * @property PostStatus $status
 * @property string     $note
 * @property Carbon     $deadline
 * @property array      $persona_ids
 * @property Carbon     $created_at
 * @property Carbon     $updated_at
 * @property Carbon     $published_at
 * @property Carbon     $deleted_at
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Post extends BaseModel implements ReactableInterface, HasCoreMedia
{
    use HasAttachment;
    use HasFactory;
    use HasTerm;
    use Reactable;
    use SoftDeletes;
    use InteractsWithCoreMedia;

    protected $table = 'cms_posts';

    protected $fillable = [
        'slug',
        'type',
        'author_id',
        'title',
        'content',
        'thumbnail',
        'seo',
        'meta',
        'properties',
        'status',
        'note',
        'deadline',
        'persona_ids',
        'creator_id',
        'published_at',
    ];

    protected $casts = [
        'seo'          => 'array',
        'type'         => PostType::class,
        'status'       => PostStatus::class,
        'published_at' => 'datetime',
        'meta'         => 'array',
        'persona_ids'  => 'array',
    ];

    public static function reactionOptions(): array
    {
        return [
            'view' => [
                'aggression'      => false,
                'aggression_type' => 'count',
            ],
            'rate' => [
                'aggression'      => false,
                'aggression_type' => 'avg',
            ],
            'like' => [
                'aggression'      => false,
                'aggression_type' => 'count',
            ],
            'dislike' => [
                'aggression'      => false,
                'aggression_type' => 'count',
            ],
        ];
    }

    // Functions
    public function signal(string $type, int $value): self
    {
        $meta = $this->meta;

        match ($type) {
            'views'     => isset($meta['views']) ? $meta['views']         += $value : $meta['views']                 = $value,
            'rates'     => isset($meta['rates']) ? $meta['rates']         += $value : $meta['rates']                 = $value,
            'likes'     => isset($meta['likes']) ? $meta['likes']         += $value : $meta['likes']                 = $value,
            'dislikes'  => isset($meta['dislikes']) ? $meta['dislikes']   += $value : $meta['dislikes']     = $value,
            'bookmarks' => isset($meta['bookmarks']) ? $meta['bookmarks'] += $value : $meta['bookmarks'] = $value,
        };

        $this->meta = $meta;

        return $this;
    }

    // Relations

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'entity');
        //            ->where('status', CommentStatus::Approved->value)
        //            ->orderByDesc('created_at');
    }

    public function approvedComments(): MorphMany
    {
        return $this
            ->morphMany(Comment::class, 'entity')
            ->where('status', CommentStatus::Approved->value)
        ;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    // Accessor
    public function personaIds(): Attribute
    {
        return new Attribute(
            get: fn () => json_decode($this->attributes['persona_ids'] ?? '', true) ?? [],
            set: fn (array $value) => $this->attributes['persona_ids'] = json_encode($value)
        );
    }

    public function getViewsAttribute()
    {
        return $this->meta['views'] ?? 0;
    }

    public function getRatesAttribute()
    {
        return $this->meta['rates'] ?? 0;
    }

    public function setRatesAttribute($value): void
    {
        $meta          = $this->meta;
        $meta['rates'] = $value;
        $this->meta    = $meta;
    }

    public function setIsFeaturedAttribute(bool $value): void
    {
        $meta                = $this->meta;
        $meta['is_featured'] = $value;
        $this->meta          = $meta;
    }

    public function getLikesAttribute()
    {
        return $this->meta['likes'] ?? 0;
    }

    public function getMainThumbnailAttribute()
    {
        $mediaThumbnail = $this->getFirstMediaUrl(MediaCollectionEnum::IMAGE->value, MediaConversionEnum::MEDIUM_THUMBNAIL->value);
        if ($mediaThumbnail) {
            return $mediaThumbnail;
        }
        return $this->thumbnail;
    }

    public function getDislikesAttribute()
    {
        return $this->meta['dislikes'] ?? 0;
    }

    public function getCreatedAtInPersianAttribute(): string
    {
        return DateTime::toJalaliWithPersianNumber($this->attributes['created_at']);
    }

    public function getTotalCommentsAttribute(): string
    {
        return Lang::toPersian($this->comments->count());
    }

    public function getPostStatusInPersianAttribute(): string
    {
        $status = $this->attributes['status'];

        return PostStatus::list()[$status];
    }

    public function getPostTypeInPersianAttribute(): string
    {
        $type = $this->attributes['type'];

        return PostType::list()[$type];
    }

    public function getDeadlineInPersianAttribute(): string
    {
        if (null === $this->attributes['deadline']) {
            return '';
        }

        return DateTime::toJalaliWithPersianNumber($this->attributes['deadline']);
    }

    public function getPostContentWordCountAttribute(): bool|int|string
    {
        return Lang::toPersian(StringUtility::wordCount($this->attributes['content'] ?? ''));
    }

    public function getReadingTimeAttribute(): int
    {
        $wordPerMinute = 200;

        return (int) ceil(StringUtility::wordCount($this->attributes['content'] ?? '') / $wordPerMinute);
    }

    public function getIsFeaturedAttribute(): bool
    {
        $postMeta = $this->meta;
        if (isset($postMeta['is_featured']) && true === $postMeta['is_featured']) {
            return true;
        }

        return false;
    }

    public function getPostAttachmentsAttribute()
    {
        $attachments = $this->attachments()->whereIn('type', [
            AttachmentType::AUDIO,
            AttachmentType::VIDEO,
            AttachmentType::IMAGE,
            AttachmentType::ATTACHMENT,
        ])->toBase()->get();

        return $attachments->groupBy('type');
    }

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

    protected static function newFactory()
    {
        return PostFactory::new();
    }

    public function getModuleName(): string
    {
        return 'cms';
    }
}
