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

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Comment\Entities\Comment;
use App\Core\Persona\Entities\Persona;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Models\BaseModel;
use App\Models\Relations\CustomHasOne;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Services\UserProductService;
use App\Modules\Marketing\Campaign\Entities\Campaign;
use App\Modules\SalesFlow\Cart\Entities\Coupon;
use App\Modules\Support\Entities\Community;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use App\Core\General\Utilities\Lang;
use Illuminate\Support\Facades\Vite;

/**
 * @property int id
 * @property ProductType type
 * @property string slug
 * @property string title
 * @property string description
 * @property string stream_service
 * @property string stream_id
 * @property Carbon starts_at
 * @property Carbon sale_starts_at
 * @property ProductAccessType access_type
 * @property int category_id
 * @property array pre_reqs
 * @property array tags
 * @property array gift_products
 * @property array $meta
 * @property array $seo
 * @property array $persona_ids
 * @property int price
 * @property int max_discount_percent
 * @property ProductStatus status
 * @property int demo_items
 * @property string banner_url
 * @property string catalogue_url
 * @property bool is_on_sale
 * @property array interviewer_ids
 * @property int requires_crm
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * // accessor
 * @property string landing_url
 * @property int is_protected
 * @property string url
 * @property string interviewers
 *
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Product extends BaseModel
{
    use HasAttachment;
    use HasFactory;
    use SoftDeletes;

    public $table = 'lms_products';

    public $perPage = 100;

    protected $casts = [
        'pre_reqs'        => 'array',
        'status'          => ProductStatus::class,
        'type'            => ProductType::class,
        'tags'            => 'array',
        'interviewer_ids' => 'array',
        'gift_products'   => 'array',
        'free_access'     => 'array',
        'persona_ids'     => 'array',
        'meta'            => 'array',
        'seo'             => 'array',
        'is_on_sale'      => 'boolean',
    ];

    protected $dates = ['starts_at', 'sale_starts_at'];

    protected $guarded = [];

    protected $appends = [
        'attachment_duration_sum',
        'banner_url'
    ];

    protected $fillable = [
        'type', 'supertype', 'age_range', 'support_type', 'slug',
        'title', 'description', 'stream_service', 'stream_id', 'starts_at',
        'sale_starts_at', 'access_type', 'category_id', 'pre_reqs', 'cycle_days',
        'tags', 'gift_products', 'estimated_time', 'meta',
        'price', 'max_discount_percent', 'status', 'demo_items', 'persona_ids', 'sale_days',
        'banner_url', 'catalogue_url', 'is_on_sale', 'interviewer_ids', 'use_streaming',
        'requires_crm', 'created_at', 'updated_at', 'free_access', 'required_interview',
        'seo', 'community_id', 'creator_id',
    ];

    public static function getOnSaleProducts($type = 'all'): Collection
    {
        return self::query()
            ->where('is_on_sale', '=', true)
            ->when(null !== $type && 'all' !== $type, static function (Builder $query) use ($type): void {
                $query->where('type', '=', $type);
            })
            ->get()
        ;
    }

    public static function getOnSaleProductAndChapters(): Collection
    {
        $products = self::getOnSaleProducts();
        foreach ($products as $product) {
            $products->push($product->items()->whereIn('type', [ProductItemType::Chapter, ProductItemType::Video, ProductItemType::Podcast, ProductItemType::Webinar])->get());
        }

        return $products;
    }

    public static function getUpcomingWebinar($hours = 48): ?Model
    {
        return self::query()
            ->where('type', '=', ProductType::OnlineWebinar)
            ->where('is_on_sale', '=', true)
            ->where('starts_at', '<', Carbon::now()->addHours($hours))
            ->where('starts_at', '>', Carbon::now()->subHours(2))
            ->first()
        ;
    }

    public static function getForSelect(?string $searchKey = null): array
    {
        return self::search($searchKey)
            ->get(['title', 'id'])
            ->toArray()
        ;
    }

    // Functions
    public function remove(): void
    {
        if ($this->enrollments->count() > 0) {
            ProductApplicationException::couldNotDeleteProductBecauseOfActiveShare();
        }
        $this->delete();
    }

    public function isPurchasable(): bool
    {
        return ProductStatus::InProgress !== $this->status;
    }

    public function isCompleted(): bool
    {
        return ProductStatus::Completed === $this->status || ProductStatus::Archived === $this->status;
    }

    public function isFree(): bool
    {
        return 0 === $this->price;
    }

    public function canBeDemoed(): bool
    {
        return $this->demo_items > 0;
    }

    public function lastItemOrderPosition(): int
    {
        $lastItemByOrderPosition = $this->items()->orderBy('order', 'desc')->first();

        return $lastItemByOrderPosition ? $lastItemByOrderPosition->order : 0;
    }

    public function hasNonChapterPublishedItems(): bool
    {
        return $this->items()->nonChapter()->published()->get()->count() > 0;
    }

    public function organizedChapters(): array
    {
        $allItems = $this->items->where('deleted_at', null)->sortBy('order');

        $chapterItems      = $allItems->whereIn('type', [ProductItemType::Chapter, ProductItemType::Heading]);
        $organizedChapters = [];
        foreach ($chapterItems as $chapter) {
            $organizedChapters[$chapter->id] = $chapter;
        }
        foreach ($organizedChapters as $chapter) {
            $chapterChildren = [];
            foreach ($allItems as $item) {
                if ($item->parent_id === $chapter->id) {
                    $chapterChildren[] = $item;
                }
            }
            $chapter->children = $chapterChildren;
        }

        return $organizedChapters;
    }

    public function isStarted(): bool
    {
        return Carbon::now()->gte($this->starts_at);
    }

    public function isAvailableForEnrollment(Enrollment $enrollment): bool
    {
        if (empty($this->sale_starts_at) || $this->isStarted()) {
            return true;
        }
        if ($enrollment->created_at->gte($this->sale_starts_at) && $enrollment->created_at->lt($this->starts_at)) {
            return false;
        }

        return true;
    }

    public function assignTo(User $user): int
    {
        $userProductService = new UserProductService();
        if ($userProductService->getEnrollment($this, $user)) {
            return $this->id;
        }
        Enrollment::free($this, $user, true)->save();

        return $this->id;
    }

    // TODO remove this after fix faculty(teacher, mentor) list
//    public function addMentor(int $mentorId): void
//    {
//        $faculty = $this->faculty ?? [];
//
//        if (\in_array($mentorId, $faculty['mentors'] ?? [], true)) {
//            throw ProductApplicationException::mentorAlreadyExists();
//        }
//
//        $faculty['mentors'][] = $mentorId;
//
//        $this->faculty = $faculty;
//
//        $this->save();
//    }
//
//    public function removeMentor(int $mentorId): void
//    {
//        $faculty = $this->faculty ?? [];
//
//        if (!\in_array($mentorId, $faculty['mentors'] ?? [], true)) {
//            throw ProductApplicationException::mentorDoesNotExists();
//        }
//        $faculty['mentors'] = array_diff($faculty['mentors'], [$mentorId]);
//
//        $this->faculty = $faculty;
//
//        $this->save();
//    }

    public function itemsCount(string $itemType): int
    {
        // TODO: cache results
        $product_item_types = $this->items->groupBy(static function ($item, $key) {
            return $item->type->key();
        })->map(static function ($item, $key) {
            return \count($item);
        })->toArray();

        return \array_key_exists($itemType, $product_item_types) ? $product_item_types[$itemType] : 0;
    }

    public function firstItem($type = null): ?Model
    {
        if (null === $type) {
            $type = ProductItemType::Video;
        }

        return $this->items->where('type', $type)->sortBy('order')->first();
    }

    // Accessors

    public function attachmentDurationSum(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->meta['attachment_duration_sum'] ?? null,
            set: fn($value) => $this->meta['attachment_duration_sum'] = $value,
        );
    }

    public function getPersonasDetailAttribute(): array
    {
        $personaIds = $this->persona_ids ?? [];

        return Persona::query()->findMany($personaIds)->toArray();
    }

    public function getTotalAttachmentsDurationsAttribute($value): int
    {
        return (int) ($this->meta['attachment_duration_sum'] ?? 0);
    }

    public function getOverallReviewAttribute($value): float
    {
        $rate = (float) ($this->meta['review_rate_avg'] ?? 0);

        return ceil(round($rate, 1));
    }

    public function setOverallReviewAttribute($value): void
    {
        $meta                    = $this->meta;
        $meta['review_rate_avg'] = ceil(round((float) $value, 1));
        $this->meta              = $meta;
    }

    public function getGiftProductsIdsAttribute(): array
    {
        return array_merge($this->gift_products['products'] ?? [], $this->gift_products['product_item'] ?? []);
    }

    public function getInterviewersAttribute()
    {
        return User::whereIn('id', $this->interviewer_ids ?? [])->get();
    }

    public function setBannerUrlAttribute($value): void
    {
        $meta               = $this->meta;
        $meta['banner_url'] = $value;
        $this->meta         = $meta;
    }

    public function getBannerUrlAttribute(): string
    {
        return $this->meta['banner_url']['url'] ?? '';
    }

    public function getBannerUrlTitleAttribute(): string
    {
        return $this->meta['banner_url']['title'] ?? '';
    }

    public function setCatalogueUrlAttribute($value): void
    {
        $meta                  = $this->meta;
        $meta['catalogue_url'] = $value;
        $this->meta            = $meta;
    }

    public function getCatalogueUrlAttribute(): string
    {
        return $this->meta['catalogue_url']['url'] ?? '';
    }

    public function getCatalogueUrlTitleAttribute(): string
    {
        return $this->meta['catalogue_url']['title'] ?? '';
    }

    public function setIntroVideoAttribute($value): void
    {
        $meta                = $this->meta;
        $meta['intro_video'] = $value;
        $this->meta          = $meta;
    }

    public function getIntroVideoAttribute(): string
    {
        return $this->meta['intro_video']['url'] ?? '';
    }

    public function getIntroVideoTitleAttribute(): string
    {
        return $this->meta['intro_video']['title'] ?? '';
    }

    public function setColorAttribute($value): void
    {
        $meta          = $this->meta;
        $meta['color'] = $value;
        $this->meta    = $meta;
    }

    public function getColorAttribute()
    {
        return $this->meta['color'] ?? '';
    }

    public function getIconAttribute()
    {
        return $this->payload['icon_single_color'] ?? Vite::asset('resources/assets/img/lms/default-icon.svg');
    }

    public function setIconSingleColorAttribute($value): void
    {
        $meta                      = $this->meta;
        $meta['icon_single_color'] = $value;
        $this->meta                = $meta;
    }

    public function getIconSingleColorAttribute(): string
    {
        return $this->meta['icon_single_color'] ?? '';
    }

    public function setIconMultiColorAttribute($value): void
    {
        $meta                     = $this->meta;
        $meta['icon_multi_color'] = $value;
        $this->meta               = $meta;
    }

    public function getIconMultiColorAttribute(): string
    {
        return $this->meta['icon_multi_color'] ?? '';
    }

    public function getChaptersAttribute(): Collection
    {
        $items = $this->items->sortBy('order')->groupBy('parent_id');
        if (0 === $items->count()) {
            return $items;
        }
        $items['roots'] = $items[''];
        unset($items['']);

        return $items;
    }

    public function getSubscribersCountAttribute(): int
    {
        return 0;
    }

    public function getBadgeAttribute(): string
    {
        $badges = [
            ProductStatus::InProgress->value => '<span class="row-status text-secondary">در حال آماده سازی</span>',
            //            ProductStatus::Presale->value => '<span class="row-status text-info">پیش ثبت نام</span>',
            ProductStatus::InProgress->value => '<span class="row-status text-warning">در حال برگزاری</span>',
            ProductStatus::Completed->value  => '<span class="row-status text-success">تکمیل شده</span>',
            ProductStatus::Archived->value   => '<span class="row-status text-danger">آرشیو شده</span>',
        ];

        return $badges[$this->status->value];
    }

    public function getPersianStartsAtAttribute(): string
    {
        return nice_date($this->starts_at, 'Y-m-d');
    }

    public function getUriAttribute(): string
    {
        return "/app/product/{$this->slug}";
    }

    public function getUrlAttribute(): string
    {
        return site_url($this->uri);
    }

    public function getEditorUrlAttribute(): string
    {
        return site_url("/app/product-editor/{$this->slug}");
    }

    public function getLandingUrlAttribute(): string
    {
        return site_url("course/{$this->slug}");
    }

    public function getShortUrlAttribute(): string
    {
        return site_url("p/{$this->id}");
    }

    public function getTitleEnAttribute(): string
    {
        return strtolower(str_replace('-', ' ', $this->slug));
    }

    public function getTitleShortAttribute(): string
    {
        return trim(strtok($this->title, '('));
    }

    public function getIsProtectedAttribute(): bool
    {
        return !empty($this->attributes['product_spot_id']);
    }

    public function getIconTagSmallAttribute(): string
    {
        return "<i class='fs-7 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function getIconTagAttribute(): string
    {
        return "<i class='fs-5 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function getIconTagLargeAttribute(): string
    {
        return "<i class='fs-3 " . ($this->category->meta('icon_class') ?? 'fa fa-graduation-cap') . "' style='color:" . ($this->category->meta('light_color') ?? '#cccccc') . "'></i>";
    }

    public function getMainPriceInPersianAttribute(): string
    {
        return Lang::toPersian(number_format($this->price));
    }

    public function getAttachmentDurationSumAttribute(): int
    {
        return (int) ($this->meta['attachment_duration_sum'] ?? 0);
    }

    public function getCategoryAttribute()
    {
        return $this->terms->where('id', $this->attributes['category_id'] ?? null)->first() ?? null;
    }

    // Scopes
    public function scopeCourses($query)
    {
        return $query->whereIn('type', [
            ProductType::OnlineCourse,
            ProductType::OnlineWebinar,
            ProductType::SubscriptionChannel,
        ]);
    }

    public function scopeNotDraft($query)
    {
        return $query->where('status', '!=', ProductStatus::InProgress);
    }

    public function scopeFunctional(Builder $query): void
    {
        $query->where('tsf', 'f');
    }

    public function scopeTechnical(Builder $query): void
    {
        $query->where('tsf', 't');
    }

    public function scopeSoftSkill(Builder $query): void
    {
        $query->where('tsf', 's');
    }

    // Relations

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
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
                    ->orWhere('slug', 'like', "%{$searchKey}%")
                    ->orWhere('title', 'like', "%{$searchKey}%")
                    ->orWhere('supertype', $searchKey)
                    ->orWhere('stream_service', 'like', "%{$searchKey}%")
                    ->orWhere('price', 'like', "%{$searchKey}%")
                    ->orWhere('age_range', 'like', "%{$searchKey}%")
                ;
            })
        ;
    }

    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')
            ->withPivot(['is_main', 'term_type'])
        ;
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function publishedItems(): HasMany
    {
        return $this->items()->whereNotNull('published_at');
    }

    public function publishedItemsExceptChapterAndHeading(): HasMany
    {
        return $this->publishedItems()->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading]);
    }

    public function publishedDemoItems(): HasMany
    {
        return $this->publishedItemsExceptChapterAndHeading()->where('is_demo', true);
    }

    public function enrollments(): MorphMany
    {
        return $this->morphMany(Enrollment::class, 'entity');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'entity');
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function userFaculty(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lms_product_faculty', 'product_id', 'user_id')
            ->withPivot(['type', 'level', 'is_main', 'share'])
            ->withTimestamps();
    }

    public function teacherFaculty(): BelongsToMany
    {
        return $this->userFaculty()->where('lms_product_faculty.type', FacultyType::Teacher);
    }

    public function mentorFaculty(): BelongsToMany
    {
        return $this->userFaculty()->where('lms_product_faculty.type', FacultyType::Mentor);
    }

    public function mainTeacherFaculty(): BelongsToMany
    {
        return $this->userFaculty()->where('lms_product_faculty.type', FacultyType::Teacher)
            ->where('lms_product_faculty.is_main', true);
    }

    public function coupons(): MorphToMany
    {
        return $this->morphToMany(Coupon::class, 'entity', 'salesflow_coupon_entities', 'entity_id');
    }

    public function primaryCoupon(): MorphToMany
    {
        return $this->coupons()
            ->where('available_count', '>', 0)
            ->orWhere(function (Builder $query){
                $query->orWhereNull('must_have_entities')
                    ->orWhereJsonContains('must_have_entities', []);
            })
            ->orderByDesc('value')
            ->limit(1);
    }

    public function relatedCampaign(): MorphToMany
    {
        $campaignTable = (new Campaign())->getMorphClass();
        $couponTable   = (new Coupon())->getMorphClass();
        $now           = now();

        return $this->primaryCoupon()
            ->select(["$campaignTable.*"])
            ->join($campaignTable, "$campaignTable.id", '=', "$couponTable.owner_id")
            ->where("$couponTable.owner_type", '=', $campaignTable)
            ->where("$campaignTable.is_active", '=', true)
            ->whereDate("$campaignTable.starts_at", '<=', $now)
            ->whereDate("$campaignTable.ends_at", '>=', $now)
            ->orderBy("$campaignTable.ends_at", 'ASC');
    }

    public function primaryCampaign(): CustomHasOne
    {
        $couponsIds = $this->coupons->pluck('id')->toArray();

        return $this->customHasOne(Campaign::class, function ($query) use ($couponsIds){
            $campaignTable = (new Campaign())->getMorphClass();
            $couponTable   = (new Coupon())->getMorphClass();
            $now           = now();

            $query
                ->select([
                    "{$campaignTable}.*",
                ])
                ->join($couponTable, function ($join) use ($couponTable, $campaignTable) {
                    $join
                        ->on("{$couponTable}.owner_id", '=', "{$campaignTable}.id")
                        ->where("{$couponTable}.owner_type", '=', $campaignTable)
                        ->where("{$couponTable}.available_count", '>', 0);
                })
                ->when($couponsIds, function ($query) use ($couponTable, $couponsIds){
                    $query->whereIn("{$couponTable}.id", $couponsIds);
                })
                ->where("{$campaignTable}.is_active", '=', true)
                ->whereDate("{$campaignTable}.starts_at", '<=', $now)
                ->whereDate("{$campaignTable}.ends_at", '>=', $now)
                ->orderByDesc("{$couponTable}.value")
                ->orderBy("{$campaignTable}.ends_at", 'ASC');
        });
    }
}
