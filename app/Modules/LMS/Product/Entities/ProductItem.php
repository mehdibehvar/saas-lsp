<?php

namespace App\Modules\LMS\Product\Entities;

use App\Modules\LMS\Assessment\Entities\Kata\Question as KataQuestion;
use App\Modules\LMS\Assessment\Entities\Quiz\Question as QuizQuestion;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Product\Database\Factories\ProductItemFactory;
use App\Modules\LMS\Product\Events\UpdateChapterAttachmentDurationSum;
use App\Modules\LMS\Product\Events\UpdateProductAttachmentDurationSum;
use App\Modules\LMS\Product\Events\UpdateProductItemAttachmentDurationSum;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\QC\Entities\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;
use App\Core\General\Utilities\Lang;
use App\Modules\LMS\QC\Entities\Note;
use App\Core\User\Facades\UserService;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Model;
use App\Core\Attachment\Entities\Attachment;
use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Modules\LMS\Assessment\Entities\Form\FormField;
use App\Modules\LMS\Product\Exceptions\Business\ProductItemApplicationException;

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
class ProductItem extends Model
{
    use HasFactory, HasAttachment, SoftDeletes;

    public $table = 'lms_product_items';

    const UPDATED_AT = null;

    protected $dates = ['published_at', 'scheduled_for'];
    protected $casts = [
        'type' => ProductItemType::class,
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

    public static function getActiveItems()
    {

    }

    /*Functions*/

    public function addAttachment(Attachment $attachment)
    {
        if ($this->hasMainVideo() && $attachment->isMainVideo()) {
            throw ProductItemApplicationException::duplicateVideo();
        }
        $this->attachments()->save($attachment);

        UpdateProductItemAttachmentDurationSum::dispatch($this);
        UpdateChapterAttachmentDurationSum::dispatch(ProductItem::find($this->parent_id));
        UpdateProductAttachmentDurationSum::dispatch(Product::find($this->product_id));
    }

    public function hasMainVideo(): bool
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO)->count() > 0;
    }

    public function removeAttachment(int $attachmentId)
    {
        $this->attachments()->where('attachment_id', $attachmentId)->delete();
        $this->attachments()->detach([$attachmentId]);
    }

    public function attachmentPayload(): array
    {
        return ['item_id' => $this->getKey(), 'item_type' => $this->type->value, 'item_title' => $this->title, 'product_id' => $this->product_id];
    }

    public function typePayload(): string
    {
        return strtolower(json_decode($this->attributes['payload'], true)['type'] ?? '');
    }

    public function mainVideo()
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO)->first();
    }

    public function next()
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

    public function firstItemOfChapter(): self
    {
        if ($this->type == ProductItemType::Chapter) {
            $firstItemOfChapter = self::query()
                ->where('product_id', $this->product_id)
                ->where('parent_id', $this->id)
                ->orderBy('order')
                ->whereNotNull('published_at')
                ->first();

            if (is_null($firstItemOfChapter)) {
                return self::query()
                    ->where('product_id', $this->product_id)
                    ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                    ->orderBy('order')
                    ->whereNotNull('published_at')
                    ->first();
            }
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

        if (($this->type == ProductItemType::Chapter) and ($this->publishedChildren()->count() <= 0)) {
            throw ProductItemApplicationException::canNotPublishChapterWithNoPublishedItems();
        }

        if ($this->isPublished()) {
            $this->published_at = null;
            if ($this->type == ProductItemType::Chapter) {
                $this->items()->update(['published_at' => null]);
            }

        } else {
            $this->published_at = Carbon::now();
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
        return in_array($this->type, [ProductItemType::Chapter]);
    }

    public function isHeading()
    {
        return in_array($this->type, [ProductItemType::Heading]);
    }

    public function remove()
    {
        $this->items()->delete();
        $this->delete();
    }

    public function haveKataQuestion(): bool
    {
        return $this->kataQuestion()->exists();
    }

    public function setGiftsAttribute($value)
    {
        $giftsAsArray = json_decode($this->attributes['payload'] ?? [], true) ?? [];
        foreach ($value as $newGift => $newGiftId) {
            $giftsAsArray['gifts'][$newGift] = $newGiftId;
        }

        $this->attributes['payload'] = json_encode($giftsAsArray);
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
        if (!in_array($this->type, [ProductItemType::Chapter])) {
            return 0;
        }
        return EnrollmentLog::query()
            ->whereIn('product_item_id',
                ProductItem::query()
                    ->where('parent_id', $this->id)
                    ->whereNotNull('published_at')
                    ->pluck('id')
                    ->toArray()
            )
            ->where('enrollment_id', $enrollmentId)
            ->whereNotNull('completed_at')
            ->count();
    }

    public function userChapterProgressPercent(int $enrollmentId): int
    {
        if (!in_array($this->type, [ProductItemType::Chapter])) {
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
        if ($this->type == ProductItemType::Quiz)
            return "/app/quiz/{$this->id}/welcome";

        if ($this->type == ProductItemType::Kata)
            return "/app/kata/{$this->id}/welcome";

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
        $giftsAsArray = json_decode($this->attributes['payload'] ?? '', true) ?? [];

        return new ProductItemGift($giftsAsArray['gifts'] ?? []);
    }

    public function getAttachmentDurationSumAttribute()
    {
        return (json_decode($this->payload ?? '', true) ?? [])['attachment_duration_sum'] ?? 0;
    }

    public function getChapterUrlAttribute(): string
    {
        return is_null($this->parent_id) ? route('course.chapter', [$this->product->slug, $this->id]) : route('course.chapter', [$this->product->slug, $this->parent_id]);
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

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class, 'parent_id');
    }

    public function publishedItems(): HasMany
    {
        return $this->hasMany(ProductItem::class, 'parent_id')->whereNotNull('published_at')->orderBy('order');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'parent_id');
    }

    public function log(): HasOne
    {
        return $this->hasOne(EnrollmentLog::class, 'product_item_id', 'id')->where('user_id', UserService::userId());
    }

    public function enrollmentLog(): HasOne
    {
        return $this->hasOne(EnrollmentLog::class);
    }

    public function rootItem(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'root_item');
    }

    public function kataQuestion(): HasOne
    {
        return $this->hasOne(KataQuestion::class, 'product_item_id');
    }

    public function quizQuestions()
    {
        $quizProductItem = self::where('parent_id', $this->id)
            ->orWhere('id', $this->id)
            ->where('type', ProductItemType::Quiz)->orderBy('order', 'asc')->pluck('id')->toArray();
        return QuizQuestion::whereIn('product_item_id', $quizProductItem);
    }

    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class, 'item_id');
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
}
