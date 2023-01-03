<?php

namespace Modules\LMS\Entities\Product;

use App\Core\User\Facades\UserService;
use Core\Attachment\Traits\HasAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Modules\LMS\Enums\ProductItemType;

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
 * @property bool is_published
 * @property Product product
 */
class ProductItem extends Model
{
    const UPDATED_AT = null;

    use HasAttachment;
    use SoftDeletes;

    protected $dates = ['published_at', 'scheduled_for'];
    protected $casts = [
        'type' => ProductItemType::class,
    ];
    protected $guarded = ['id'];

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

    public function addAttachment(Attachment $attachment)
    {
        if ($this->has_main_video() && $attachment->is_main_video()) {
            throw new DuplicateVideoException('یک آیتم نمی تواند بیش از یک ویدیوی اصلی داشته باشد');
        }
        $this->attachments()->save($attachment);
    }

    public function has_main_video(): bool
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO())->count() > 0;

    }

    public function removeAttachment(int $attachmentId)
    {
        $this->attachments()->where('attachment_id', $attachmentId)->delete();
        $this->attachments()->detach([$attachmentId]);
    }

    public function attachment_payload(): array
    {
        return ['item_id' => $this->getKey(), 'item_type' => $this->type->value, 'item_title' => $this->title, 'product_id' => $this->product_id];
    }

    public function type_payload(): string
    {
        return strtolower(json_decode($this->attributes['payload'], true)['type'] ?? '');
    }

    public function main_video()
    {
        return $this->attachments()->where('type', AttachmentType::MAIN_VIDEO())->first();
    }

    public function next()
    {
        $ignore_types = [ProductItemType::Chapter, ProductItemType::Heading];

        return self::where('product_id', $this->product_id)
            ->whereNotIn('type', $ignore_types)
            ->where('published_at', '!=', null)
            ->where('order', '>', $this->order)
            ->orderBy('order')->first();
    }

    public function prev()
    {
        $ignore_types = [ProductItemType::Chapter, ProductItemType::Heading];
        return self::where('product_id', $this->product_id)
            ->whereNotIn('type', $ignore_types)
            ->where('published_at', '!=', null)
            ->where('order', '<', $this->order)
            ->orderByDesc('order')->first();
    }

    public function none_video_attachments(): Collection
    {
        return $this->attachments()->where('type', '<>', AttachmentType::MAIN_VIDEO())->get();
    }

    public function user_notes(int $user_id): Collection
    {
        return $this->notes()->where('user_id', $user_id)->get();
    }

    public function current_user_notes(): Collection
    {
        return $this->user_notes(UserService::userId());
    }

    public function user_items(): HasMany
    {
        return $this->hasMany(UserItem::class, 'item_id');
    }

    public function togglePublish()
    {
        if (!$this->is_published && $this->type->is(ProductItemType::Video) && empty($this->main_video())) {
            throw CouldNotPublishProductItem::causeOfItemDoesNotHaveMainVideo($this->id);
        }
        if ($this->is_published) {
            $this->published_at = null;
            if ($this->type->is(ProductItemType::Chapter)) {
                $this->items()->update(['published_at' => null]);
            }

        } else {
            $this->published_at = \Carbon\Carbon::now();
        }
        $this->causes('productItem.published', ['item' => $this, 'is_published' => $this->is_published]);
        $this->save();
    }

    public function present(): ProductItemPresenter
    {
        return new ProductItemPresenter($this);
    }

    public function scheduleFor(string $date): void
    {
        if ($this->type->is(ProductItemType::Video) && empty($this->main_video())) {
            throw CouldNotScheduleProductItem::causeOfItemDoesNotHaveMainVideo($this->id);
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
        $this->kataQuestion()->exists();
    }

    public function setGiftsAttribute($value)
    {
        $giftsAsArray = json_decode($this->attributes['payload'] ?? [], true) ?? [];
        foreach ($value as $newGift => $newGiftId) {
            $giftsAsArray['gifts'][$newGift] = $newGiftId;
        }

        $this->attributes['payload'] = json_encode($giftsAsArray);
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

    public function getIsPublishedAttribute(): bool
    {
        return !is_null($this->attributes['published_at']);
    }

    public function getIsScheduledAttribute(): bool
    {
        return !is_null($this->attributes['scheduled_for']);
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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ProductItem::class, 'parent_id');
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
}
