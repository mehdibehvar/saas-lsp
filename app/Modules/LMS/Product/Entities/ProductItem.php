<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\Media\Services\Contracts\HasCoreMedia;
use App\Core\Media\Traits\InteractsWithCoreMedia;
use App\Core\Quiz\Entities\Quiz;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Database\Factories\ProductItemFactory;
use App\Modules\LMS\QC\Entities\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use App\Core\General\Utilities\Lang;
use App\Modules\LMS\QC\Entities\Note;
use App\Core\User\Facades\UserService;
use App\Modules\Support\Entities\Topic;
use App\Models\BaseModel;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;
use Spatie\MediaLibrary\HasMedia;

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
    use HasFactory, HasAttachment, SoftDeletes, InteractsWithCoreMedia;

    public $table = 'lms_product_items';

    const UPDATED_AT = null;

    protected $dates = ['published_at', 'scheduled_for'];
    protected $casts = [
        'type' => ProductItemType::class,
        'payload' => 'array'
    ];
    protected $appends = [
        'is_published'
    ];
    protected $guarded = [];

    protected static function newFactory(): ProductItemFactory
    {
        return ProductItemFactory::new();
    }

    public static function findWithAllData(int $item_id)
    {
        return self::with([
            'attachments',
            'topics' => function ($query) {
                $query->orderBy('opened_at', 'desc');
            }
        ])->find($item_id);
    }

    /*Functions*/
    public function hasMainVideo(): bool
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO)->count() > 0;
    }

    public function attachmentPayload(): array
    {
        return ['item_id' => $this->getKey(), 'item_type' => $this->type->value, 'item_title' => $this->title, 'product_id' => $this->product_id];
    }

    public function typePayload(): string
    {
        return strtolower($this->payload['type'] ?? '');
    }

    public function mainVideo()
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO)->first();
    }

    public function next(): ?self
    {
        $ignoreTypes = ($this->type != ProductItemType::Chapter) ?
            [ProductItemType::Chapter, ProductItemType::Heading] :
            [ProductItemType::Heading];

        if ($this->type == ProductItemType::Chapter) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', $ignoreTypes)
                ->whereIn('type', [ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->where('order', '>', $this->order)
                ->orderBy('order')
                ->first();
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', $ignoreTypes)
            ->whereNotNull('published_at')
            ->where('order', '>', $this->order)
            ->orderBy('order')
            ->first();
    }

    public function prev()
    {
        $ignoreTypes = ($this->type != ProductItemType::Chapter) ?
            [ProductItemType::Chapter, ProductItemType::Heading] :
            [ProductItemType::Heading];

        if ($this->type == ProductItemType::Chapter) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', $ignoreTypes)
                ->whereIn('type', [ProductItemType::Chapter])
                ->whereNotNull('published_at')
                ->where('order', '<', $this->order)
                ->orderByDesc('order')
                ->first();
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', $ignoreTypes)
            ->whereNotNull('published_at')
            ->where('order', '<', $this->order)
            ->orderByDesc('order')
            ->first();
    }

    public function firstItemOfChapter(): ?self
    {
        if ($this->type != ProductItemType::Chapter) {
            return self::query()
                ->where('product_id', $this->product_id)
                ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                ->orderBy('order')
                ->whereNotNull('published_at')
                ->first();
        }

        $firstItemOfChapter = self::query()
            ->where('product_id', $this->product_id)
            ->where('parent_id', $this->id)
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first();

        if (null !== $firstItemOfChapter) {
            return $firstItemOfChapter;
        }

        return self::query()
            ->where('product_id', $this->product_id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first();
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
        return $this->userNotes(UserService::userId());
    }

    public function togglePublish(): void
    {
        if (!$this->isPublished() && empty($this->mainVideo()) && $this->type == ProductItemType::Video) {
            throw ProductItemApplicationException::couldNotPublishProductItem();
        }

        if (!$this->isPublished() && $this->type == ProductItemType::Chapter && $this->publishedChildren()->count() <= 0) {
            throw ProductItemApplicationException::canNotPublishChapterWithNoPublishedItems();
        }

        if (
            !$this->isPublished() &&
            ($this->type === ProductItemType::Quiz || $this->type === ProductItemType::Kata) &&
            ! Quiz::query()->where('entity_id', $this->id)->where('entity_type', $this->getMorphClass())->has('questions')->exists()
        ) {
            throw ProductItemApplicationException::canNotPublishQuizWithNoQuestion();
        }

        if ($this->isPublished() && $this->parent && $this->parent->publishedChildren()->whereNot('id', $this->id)->count() <= 0) {
            $this->parent->update(['published_at' => null]);
        }

        if (!$this->isPublished()) {
            $this->published_at = Carbon::now();
            $this->save();
            return;
        }

        $this->published_at = null;
        if ($this->type == ProductItemType::Chapter) {
            $this->items()->update(['published_at' => null]);
        }

        $this->save();
    }

    public function scheduleFor(string $date): void
    {
        if ($this->type == ProductItemType::Video && empty($this->mainVideo())) {
            throw ProductItemApplicationException::itemDoesNotHaveVideo();
        }
        $scheduleDate = Carbon::parse($date);
        $now = Carbon::now();
        if ($scheduleDate->lte($now)) {
            throw new \RuntimeException('تاریخ انتشار برای آینده نمی تواند از تاریخ گذشته یا امروز باشد');
        }
        $this->scheduled_for = $scheduleDate;
        $this->save();
    }

    public function isChapter()
    {
        return $this->type == ProductItemType::Chapter;
    }

    public function isHeading()
    {
        return $this->type == ProductItemType::Heading;
    }

    public function remove()
    {
        $this->items()->delete();
        $this->delete();
    }

    public function setGiftsAttribute($value)
    {
        $giftsAsArray = $this->payload ?? [];
        foreach ($value as $newGift => $newGiftId) {
            $giftsAsArray['gifts'][$newGift] = $newGiftId;
        }

        $this->attributes['payload'] = $giftsAsArray;
    }

    public function persianPublishDate(): string
    {
        if (!$this->published_at) {
            return 'نامشخص';
        }
        return Lang::toPersian($this->published_at, '%d %B %Y');
    }

    public function persianScheduleDate(): string
    {
        if (!$this->scheduled_for) {
            return 'نامشخص';
        }
        return Lang::toPersian($this->scheduled_for, '%d %B %Y');
    }

    public function isPublished(): bool
    {
        return !is_null($this->published_at);
    }

    public function isScheduled(): bool
    {
        return !is_null($this->scheduled_for);
    }

    public function userCompletedChapterItems(int $enrollmentId): int
    {
        if ($this->type != ProductItemType::Chapter) {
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
            ->count();
    }

    public function userChapterProgressPercent(int $enrollmentId): int
    {
        if ($this->type != ProductItemType::Chapter) {
            return 0;
        }

        return EnrollmentLog::query()
            ->where('enrollment_id', $enrollmentId)
            ->where('product_item_id', $this->id)
            ->where('user_id', UserService::userId())
            ->first()
            ?->progress_percent ?? 0;
    }

    /* Accessors */
    public function getUriAttribute(): string
    {
        if ($this->type == ProductItemType::Quiz) {
            return "/app/quiz/{$this->id}/welcome";
        }

        if ($this->type == ProductItemType::Kata) {
            return "/app/kata/{$this->id}/welcome";
        }

        return "/app/product/{$this->product->slug}/item/$this->id";
    }

    public function getUrlAttribute()
    {
        return site_url($this->uri);
    }

    public function getShortUrlAttribute(): string
    {
        return site_url("i/$this->id");
    }

    public function getIsPublishedAttribute()
    {
        return !is_null($this->published_at);
    }

    public function getTypeInPersianAttribute(): string
    {
        return match ($this) {
            ProductItemType::Chapter => 'فصل',
            ProductItemType::Video => 'ویدیو',
            ProductItemType::Podcast => 'فایل صوتی',
            ProductItemType::Text => 'متن',
            ProductItemType::Quiz => 'آزمون',
            ProductItemType::Webinar => 'وبینار',
            ProductItemType::Kata => 'تمرین',
            ProductItemType::Heading => 'سرتیتر',
            default => 'آیتم',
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

        return (int)($payload['attachment_duration_sum'] ?? 0);
    }

    public function getChapterUrlAttribute(): string
    {
        if (null === $this->parent_id) {
            return route('course.chapter', [$this->product->slug, $this->id]);
        }

        return route('course.chapter', [$this->product->slug, $this->parent_id]);
    }

    public function getItemUrlAttribute(): string
    {
        return is_null($this->parent_id)
            ? route('course.item', [$this->product->slug, $this->id, $this->firstItemOfChapter()?->id])
            : route('course.item', [$this->product->slug, $this->parent_id, $this->id]);
    }

    /* Relations */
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
            ->orWhere('type', ProductItemType::Contest);
    }

    public function scopePublishedItems($query, int $productId)
    {
        return $query->where('product_id', $productId)
            ->whereNotIn('type', [ProductItemType::Chapter,ProductItemType::Heading])
            ->whereNotNull('published_at');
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
        return $this->hasMany(ProductItem::class, 'parent_id');
    }

    public function publishedItems(): HasMany
    {
        return $this->hasMany(ProductItem::class, 'parent_id')
            ->whereNotNull('published_at')
            ->orderBy('order');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'parent_id');
    }

    public function log(): HasOne
    {
        return $this->hasOne(EnrollmentLog::class, 'product_item_id', 'id')
            ->where('user_id', UserService::userId());
    }

    public function enrollmentLog(): HasOne
    {
        return $this->hasOne(EnrollmentLog::class);
    }

    public function rootItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'root_item');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ProductItem::class, 'parent_id', 'id');
    }

    public function publishedChildren(): HasMany
    {
        return $this->hasMany(ProductItem::class, 'parent_id', 'id')
            ->whereNotNull('published_at')
            ->orderBy('order');
    }

    public function getModuleName(): string
    {
        return 'product';
    }
}
