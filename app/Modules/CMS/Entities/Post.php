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
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Persona\Traits\HasPersonas;
use App\Core\Term\Entities\HasTerm;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Modules\CMS\Database\Factories\PostFactory;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Enums\PostType;
use App\Traits\CacheableModel;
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
    use CacheableModel;
    use HasAttachment;
    use HasFactory;
    use HasPersonas;
    use HasTerm;
    use InteractsWithCoreMedia;
    use Reactable;
    use SoftDeletes;

    // Cache key for model
    public static array $cacheKey = [
        'media_count' => [
            'relatedEntity' => MediaLibrary::class,
            'cast'          => 'int',
        ],
        'gallery_count' => [
            'relatedEntity' => MediaLibrary::class,
            'cast'          => 'int',
        ],
    ];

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
        'vocabulary_en',
        'vocabulary_fa',
    ];

    protected $casts = [
        'seo'          => 'json',
        'meta'         => 'json',
        'properties'   => 'json',
        'type'         => PostType::class,
        'status'       => PostStatus::class,
        'published_at' => 'datetime',
        'deadline'     => 'datetime',
        'persona_ids'  => 'array',
    ];

    public function getModuleName(): string
    {
        return 'cms';
    }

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

    public function scopeSearch(Builder $query, ?string $searchKey): Builder
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query->where(static function (Builder $query) use ($searchKey): void {
            $query
                ->orWhere('title', 'LIKE', "%{$searchKey}%")
                ->orWhere('slug', 'LIKE', "%{$searchKey}%")
            ;
        });
    }

    public function scopeSearchInClient(Builder $query, ?string $searchKey): Builder
    {
        if (empty($searchKey)) {
            return $query;
        }

        return $query->where(static function (Builder $query) use ($searchKey): void {
            $query
                ->orWhere('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%{$searchKey}%")
                ->orWhere('slug', 'LIKE', "%{$searchKey}%")
            ;
        });
    }

    // Functions
    public function signal(string $type, int $value): self
    {
        $meta         = $this->meta;
        $allowedTypes = ['views', 'rates', 'likes', 'dislikes', 'bookmarks'];

        if (\in_array($type, $allowedTypes, true)) {
            $meta[$type] = ($meta[$type] ?? 0) + $value;
        }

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

    /**
     * @deprecated TODO: use author instead then remove this
     * @see Post::author()
     *
     * @author Behnam Moradi
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    /**
     * Get the author of the post.
     *
     * @author Behnam Moradi
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    // Accessor
    public function personaIds(): Attribute
    {
        return new Attribute(
            get: fn () => json_decode($this->attributes['persona_ids'] ?? '', true) ?? [],
            set: fn (array $value) => $this->attributes['persona_ids'] = json_encode($value)
        );
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::IMAGE->value => MediaDefaultsEnum::POST->value,
        ];
    }

    public function getOwnerId(): ?int
    {
        return $this->creator_id;
    }

    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }

    protected function views(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ($this->meta['views'] ?? 0)
        );
    }

    protected function rates(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ($this->meta['rates'] ?? 0),
            set: fn ($value) => [
                'meta' => json_encode(array_merge($this->meta, [
                    'rates' => $value,
                ])),
            ]
        );
    }

    protected function isFeatured(): Attribute
    {
        return Attribute::make(
            get: fn () => isset($this->meta['is_featured']) && true === $this->meta['is_featured'],
            set: fn ($value) => [
                'meta' => json_encode(array_merge($this->meta, [
                    'is_featured' => $value,
                ])),
            ]
        );
    }

    protected function likes(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ($this->meta['likes'] ?? 0)
        );
    }

    protected function thumbnail(): Attribute
    {
        return Attribute::make(
            get: function () {
                return MediaTransformUtility::handle($this, MediaCollectionEnum::IMAGE, MediaTransformTypeEnum::IMAGE);
            }
        );
    }

    protected function dislikes(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ($this->meta['dislikes'] ?? 0)
        );
    }

    protected function createdAtInPersian(): Attribute
    {
        return Attribute::make(
            get: fn () => DateTime::toJalaliWithPersianNumber($this->attributes['created_at'])
        );
    }

    protected function totalComments(): Attribute
    {
        return Attribute::make(
            get: fn () => Lang::toPersian($this->comments->count())
        );
    }

    protected function postStatusInPersian(): Attribute
    {
        return Attribute::make(
            get: fn () => PostStatus::list()[$this->attributes['status']]
        );
    }

    protected function postTypeInPersian(): Attribute
    {
        return Attribute::make(
            get: fn () => PostType::list()[$this->attributes['type']]
        );
    }

    protected function deadlineInPersian(): Attribute
    {
        return Attribute::make(
            get: fn () => null === $this->attributes['deadline'] ?
                '' : DateTime::toJalaliWithPersianNumber($this->attributes['deadline'])
        );
    }

    protected function readingTime(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ceil(StringUtility::wordCount($this->attributes['content'] ?? '') / 200)
        );
    }

    protected function postAttachments(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attachments()->whereIn('type', [
                AttachmentType::AUDIO,
                AttachmentType::VIDEO,
                AttachmentType::IMAGE,
                AttachmentType::ATTACHMENT,
            ])->toBase()->get()->groupBy('type')
        );
    }
}
