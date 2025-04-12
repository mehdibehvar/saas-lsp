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

namespace App\Modules\LMS\Product\Entities;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use App\Core\General\Utilities\Lang;
use App\Core\Media\Entities\MediaLibrary;
use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultsEnum;
use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Models\BaseModel;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use App\Modules\LMS\QC\Entities\Note;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\Support\Entities\Topic;
use App\Traits\CacheableModel;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * @property int id
 * @property int root_item
 * @property int parent_id
 * @property int product_id
 * @property int teacher_id
 * @property ProductItemType type
 * @property string title
 * @property string description
 * @property bool is_demo
 * @property bool is_wrapper
 * @property array payload
 * @property int order
 * @property int created_by
 * @property Carbon published_at
 * @property Carbon scheduled_for
 * @property Carbon created_at
 * accessors
 * @property Product product
 */
class ProductItem extends BaseModel implements HasCoreMedia
{
    use CacheableModel;
    use HasAttachment;
    use HasFactory;
    use InteractsWithCoreMedia;
    use SoftDeletes;

    public const UPDATED_AT = null;

    public $table = 'lms_product_items';

    public static array $cacheKey = [
        [
            'key'           => 'question_count',
            'relatedEntity' => Question::class,
            'cast'          => 'int',
        ],
        [
            'key'           => 'quiz_duration',
            'relatedEntity' => Quiz::class,
            'cast'          => 'int',
        ],
        [
            'key'           => 'duration',
            'relatedEntity' => MediaLibrary::class,
            'cast'          => 'float',
        ],
        [
            'key'           => 'duration',
            'relatedEntity' => self::class,
            'cast'          => 'float',
        ],
        [
            'key'           => 'item_count',
            'relatedEntity' => self::class,
            'cast'          => 'int',
        ],
        [
            'key'           => 'main_video',
            'relatedEntity' => MediaLibrary::class,
            'cast'          => 'array',
        ],
        [
            'key'           => 'reviews',
            'relatedEntity' => Review::class,
            'cast'          => 'array',
        ],
        [
            'key'           => 'topic_count',
            'relatedEntity' => Topic::class,
            'cast'          => 'int',
        ],
    ];

    protected $dates = ['published_at', 'scheduled_for'];

    protected $casts = [
        'type'    => ProductItemType::class,
        'payload' => 'array',
    ];

    protected $appends = [
        'is_published',
    ];

    protected $guarded = ['id'];

    // Functions
    public function hasMainVideo(): bool
    {
        return !empty($this->main_video);
    }

    public function attachmentPayload(): array
    {
        return [
            'item_id'    => $this->getKey(),
            'item_type'  => $this->type->value,
            'item_title' => $this->title,
            'product_id' => $this->product_id,
        ];
    }

    public function typePayload(): string
    {
        return strtolower($this->payload['type'] ?? '');
    }

    public function next(): ?self
    {
        $ignoreTypes = (ProductItemType::Chapter !== $this->type) ?
            [ProductItemType::Chapter, ProductItemType::Heading] :
            [ProductItemType::Heading];

        if (ProductItemType::Chapter === $this->type) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', $ignoreTypes)
                ->whereIn('type', [ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->where('order', '>', $this->order)
                ->orderBy('order')
                ->first()
            ;
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', $ignoreTypes)
            ->whereNotNull('published_at')
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first()
        ;
    }

    public function prev()
    {
        $ignoreTypes = (ProductItemType::Chapter !== $this->type) ?
            [ProductItemType::Chapter, ProductItemType::Heading] :
            [ProductItemType::Heading];

        if (ProductItemType::Chapter === $this->type) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', $ignoreTypes)
                ->whereIn('type', [ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->where('order', '<', $this->order)
                ->orderByDesc('order')
                ->first()
            ;
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', $ignoreTypes)
            ->whereNotNull('published_at')
            ->where('order', '<', $this->order)
            ->orderByDesc('order')
            ->first()
        ;
    }

    public function firstItemOfChapter(): ?self
    {
        if (ProductItemType::Chapter !== $this->type) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                ->orderBy('order')
                ->whereNotNull('published_at')
                ->first()
            ;
        }

        $firstItemOfChapter = self::query()
            ->where('product_id', $this->product_id)
            ->where('parent_id', $this->id)
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first()
        ;

        if (null !== $firstItemOfChapter) {
            return $firstItemOfChapter;
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first()
        ;
    }

    public function noneVideoAttachments()
    {
        return $this->attachments()->where('type', '<>', AttachmentType::MAIN_VIDEO)->get();
    }

    public function userNotes(int $userId)
    {
        return $this->notes()->where('user_id', $userId)->get();
    }

    public function currentUserNotes()
    {
        return $this->userNotes(Auth::id());
    }

    /** @deprecated */
    public function togglePublish(): void
    {
        deprecated_log();
        $mainVideo = $this->main_video;
        if (!$this->isPublished() && empty($mainVideo) && ProductItemType::Video === $this->type) {
            throw ProductItemApplicationException::couldNotPublishProductItem();
        }

        if (!$this->isPublished() && ProductItemType::Chapter === $this->type && $this->publishedChildren()->count() <= 0) {
            throw ProductItemApplicationException::canNotPublishChapterWithNoPublishedItems();
        }

        if (!$this->isPublished()
            && (ProductItemType::Quiz === $this->type || ProductItemType::Kata === $this->type)
            && !Quiz::query()->where('product_item_id', $this->id)->has('questions')->exists()
        ) {
            throw ProductItemApplicationException::canNotPublishQuizWithNoQuestion();
        }

        if ($this->isPublished() && $this->parent && $this->parent->publishedChildren()->whereNot('id', $this->id)->count() <= 0) {
            $this->parent->update([
                'published_at' => null,
            ]);
        }

        if (!$this->isPublished()) {
            $this->published_at = Carbon::now();
            $this->save();

            return;
        }

        $this->published_at = null;
        if (ProductItemType::Chapter === $this->type) {
            $this->items()->update([
                'published_at' => null,
            ]);
        }

        $this->save();
    }

    /** @deprecated */
    public function scheduleFor(string $date): void
    {
        deprecated_log();
        if (ProductItemType::Video === $this->type && empty($this->main_video)) {
            throw ProductItemApplicationException::itemDoesNotHaveVideo();
        }
        $scheduleDate = Carbon::parse($date);
        $now          = Carbon::now();
        if ($scheduleDate->lte($now)) {
            throw new \RuntimeException('تاریخ انتشار برای آینده نمی تواند از تاریخ گذشته یا امروز باشد');
        }
        $this->scheduled_for = $scheduleDate;
        $this->save();
    }

    public function isChapter()
    {
        return ProductItemType::Chapter === $this->type;
    }

    public function isHeading()
    {
        return ProductItemType::Heading === $this->type;
    }

    public function remove(): void
    {
        $this->items()->delete();
        $this->delete();
    }

    public function setGiftsAttribute($value): void
    {
        $giftsAsArray = $this->payload ?? [];
        foreach ($value as $newGift => $newGiftId) {
            $giftsAsArray['gifts'][$newGift] = $newGiftId;
        }

        $this->attributes['payload'] = $giftsAsArray;
    }

    /** @deprecated */
    public function persianPublishDate(): string
    {
        deprecated_log();
        if (!$this->published_at) {
            return 'نامشخص';
        }

        return Lang::toPersian($this->published_at, '%d %B %Y');
    }

    /** @deprecated */
    public function persianScheduleDate(): string
    {
        deprecated_log();
        if (!$this->scheduled_for) {
            return 'نامشخص';
        }

        return Lang::toPersian($this->scheduled_for, '%d %B %Y');
    }

    /** @deprecated */
    public function isScheduled(): bool
    {
        deprecated_log();
        return null !== $this->scheduled_for;
    }

    public function userCompletedChapterItems(int $enrollmentId): int
    {
        if (ProductItemType::Chapter !== $this->type) {
            return 0;
        }

        return EnrollmentLog::query()
            ->join(
                'lms_product_items',
                fn ($join) => $join->on(
                    'lms_product_items.id',
                    '=',
                    'lms_enrollment_logs.product_item_id'
                )
                    ->where('lms_product_items.parent_id', $this->id)
                    ->whereNotNull('lms_product_items.published_at')
            )
            ->where('enrollment_id', $enrollmentId)
            ->whereNotNull('completed_at')
            ->count()
        ;
    }

    public function userChapterProgressPercent(int $enrollmentId): int
    {
        if (ProductItemType::Chapter !== $this->type) {
            return 0;
        }

        return EnrollmentLog::query()
            ->where('enrollment_id', $enrollmentId)
            ->where('product_item_id', $this->id)
            ->where('user_id', Auth::id())
            ->first()
            ?->progress_percent ?? 0
        ;
    }

    // Accessors
    public function getUriAttribute(): string
    {
        if (ProductItemType::Quiz === $this->type) {
            return "/app/quiz/{$this->id}/welcome";
        }

        if (ProductItemType::Kata === $this->type) {
            return "/app/kata/{$this->id}/welcome";
        }

        return "/app/product/{$this->product->slug}/item/{$this->id}";
    }

    public function getUrlAttribute()
    {
        return site_url($this->uri);
    }

    public function getShortUrlAttribute(): string
    {
        return site_url("i/{$this->id}");
    }

    public function getTypeInPersianAttribute(): string
    {
        return match ($this) {
            ProductItemType::Chapter => 'فصل',
            ProductItemType::Video   => 'ویدیو',
            ProductItemType::Podcast => 'فایل صوتی',
            ProductItemType::Text    => 'متن',
            ProductItemType::Quiz    => 'آزمون',
            ProductItemType::Webinar => 'وبینار',
            ProductItemType::Kata    => 'تمرین',
            ProductItemType::Heading => 'سرتیتر',
            default                  => 'آیتم',
        };
    }

    public function getGiftsAttribute(): ProductItemGift
    {
        $giftsAsArray = $this->payload ?? [];

        return new ProductItemGift($giftsAsArray['gifts'] ?? []);
    }

    public function getAttachmentDurationSumAttribute(): int
    {
        $payload = $this->payload;
        if (empty($payload)) {
            return 0;
        }

        return (int) ($payload['attachment_duration_sum'] ?? 0);
    }

    // Relations
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at');
    }

    public function scopeNonChapter($query)
    {
        return $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]);
    }

    public function scopeCertification($query)
    {
        return $query->where('type', ProductItemType::Assessment)
            ->orWhere('type', ProductItemType::Contest)
        ;
    }

    public function scopePublishedItems($query, int $productId)
    {
        return $query->where('product_id', $productId)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
        ;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'item_id');
    }

    public function topics(): MorphMany
    {
        return $this->morphMany(Topic::class, 'entity');
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'entity');
    }

    public function items(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function publishedItems(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->whereNotNull('published_at')
            ->orderBy('order')
        ;
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    // TODO please don't use this relation anywhere. use against `currentUserEnrollmentLog`
    public function log(): HasOne
    {
        Log::channel('sentry_and_default')->error('product item log relation', debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));

        return $this->hasOne(EnrollmentLog::class, 'product_item_id', 'id')
            ->where('user_id', Auth::id())
        ;
    }

    public function currentUserEnrollmentLog(): HasOne
    {
        return $this->hasOne(EnrollmentLog::class, 'product_item_id', 'id')
            ->where('user_id', Auth::id())
        ;
    }

    public function currentUserEnrollment(): MorphOne
    {
        return $this->morphOne(Enrollment::class, 'entity')
            ->where('user_id', Auth::id())
        ;
    }

    public function rootItem(): BelongsTo
    {
        return $this->belongsTo(self::class, 'root_item');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id');
    }

    public function publishedChildren(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id', 'id')
            ->whereNotNull('published_at')
            ->orderBy('order')
        ;
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function questions(): HasManyThrough
    {
        return $this->hasManyThrough(Question::class, Quiz::class);
    }

    public function getModuleName(): string
    {
        return 'product';
    }

    public function getMediaDefaultReplacements(): array
    {
        return [
            MediaCollectionEnum::IMAGE->value => MediaDefaultsEnum::LMS_ITEM->value,
        ];
    }

    protected function isPublished(): Attribute
    {
        return Attribute::make(
            get: fn () => null !== $this->published_at,
        );
    }
}
