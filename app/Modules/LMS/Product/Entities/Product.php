<?php

namespace App\Modules\LMS\Product\Entities;

use App\Core\Attachment\Traits\HasAttachment;
use App\Core\Comment\Entities\Comment;
use App\Core\Persona\Entities\Persona;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Product\Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Support\Carbon;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Core\General\Utilities\Lang;
use App\Core\User\Facades\UserService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\DTOs\UpdateProductDTO;
use App\Modules\LMS\Product\Enums\ProductItemType;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Assessment\Entities\Certification\Assessment;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;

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
 * @property int price
 * @property int max_discount_percent
 * @property ProductStatus status
 * @property int demo_items
 * @property string banner_url
 * @property string catalogue_url
 * @property int is_on_sale
 * @property array interviewer_ids
 * @property int requires_crm
 * @property Carbon created_at
 * @property Carbon updated_at
 *
 * // accessor
 * @property string landing_url
 * @property int is_protected
 * @property string url
 * @property array faculty
 * @property string interviewers
 * @method static Builder search(?string $searchKey, bool $inClient = false)
 */
class Product extends Model
{
    use HasFactory, HasAttachment;

    public $table = 'lms_products';
    public $perPage = 100;

    protected $casts = [
        'pre_reqs' => 'array',
        'status' => ProductStatus::class,
        'type' => ProductType::class,
        'tags' => 'array',
        'interviewer_ids' => 'array',
        'gift_products' => 'array',
        'faculty' => 'array',
        'free_access' => 'array',
        'persona_ids' => 'array',
        'teachers' => 'array'
    ];
    protected $dates = ['starts_at', 'sale_starts_at'];
    protected $guarded = [];

    protected $fillable = [
        'type', 'supertype', 'age_range', 'support_type', 'slug',
        'title', 'description', 'stream_service', 'stream_id', 'starts_at',
        'sale_starts_at', 'access_type', 'category_id', 'pre_reqs', 'cycle_days',
        'tags', 'gift_products', 'teachers', 'mentors', 'estimated_time',
        'faculty', 'meta',
        'price', 'max_discount_percent', 'status', 'demo_items', 'persona_ids', 'sale_days',
        'banner_url', 'catalogue_url', 'is_on_sale', 'interviewer_ids', 'is_downloadable',
        'requires_crm', 'created_at', 'updated_at', 'free_access', 'required_interview',
        'seo', 'community_id', 'creator_id',
    ];

    protected static function newFactory()
    {
        return ProductFactory::new();
    }

    public static function new(UpdateProductDTO $productDTO): Product
    {
        $existProduct = self::where('slug', ProductSlug::fromString($productDTO->getSlug()))->first();
        if ($existProduct) {
            throw ProductApplicationException::theProductSlugMustBeUnique();
        }

        return Product::create([
            'type' => ProductType::from($productDTO->getProductType()),
            'title' => $productDTO->getTitle(),
            'slug' => ProductSlug::fromString($productDTO->getSlug()),
            'age_range' => $productDTO->getAgeRange(),
            'support_type' => $productDTO->getSupportType(),
            'supertype' => $productDTO->getSupertype(),
            'starts_at' => $productDTO->getStartsAt(),
            'category_id' => $productDTO->getCategoryId(),
            'pre_reqs' => $productDTO->getPreReqs(),
            'tags' => $productDTO->getTags(),
            'gift_products' => $productDTO->getGiftProducts(),
            'estimated_time' => $productDTO->getEstimatedTime(),
            'price' => $productDTO->getPrice(),
            'status' => ProductStatus::from($productDTO->getStatus()),
            'creator_id' => UserService::userId(),
            'is_on_sale' => $productDTO->getIsOnSale(),
            'interviewer_ids' => $productDTO->getInterviewerIds(),
            'teachers' => $productDTO->getTeachers(),
            'free_access' => $productDTO->getFreeAccess(),
            'stream_service' => $productDTO->getStreamService(),
            'stream_id' => $productDTO->getStreamId(),
            'is_downloadable' => $productDTO->getIsDownloadable(),
            'required_interview' => $productDTO->getIsRequiredInterview(),
            'sale_days' => $productDTO->getSaleDays(),
            'cycle_days' => $productDTO->getCycleDays(),
            'persona_ids' => $productDTO->getPersonaIds(),
            'community_id' => $productDTO->getCommunityId(),
        ]);
    }

    public static function getOnSaleProducts($type = 'all')
    {
        $products = Product::where('is_on_sale', 1);
        if (!in_array($type, [null, 'all']))
            $products = $products->where('type', $type);
        return $products->get();
    }

    public static function getOnSaleProductAndChapters()
    {
        $products = self::getOnSaleProducts();
        foreach ($products as $product) {
            $products->push($product->items()->whereIn('type', [ProductItemType::Chapter, ProductItemType::Video, ProductItemType::Podcast, ProductItemType::Webinar])->get());
        }

        return $products;
    }

    public static function getUpcomingWebinar($hours = 48)
    {
        return Product::where('type', ProductType::OnlineWebinar)->where('is_on_sale', 1)
            ->where('starts_at', '<', Carbon::now()->addHours($hours))
            ->where('starts_at', '>', Carbon::now()->subHours(2))
            ->first();
    }

    public static function getForSelect(?string $searchKey = null)
    {
        return self::query()
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('id', '=', $searchKey)
                    ->orWhere('title', 'LIKE', "%$searchKey%");
            })->get(['title', 'id'])->toArray();
    }

    /*Functions*/
    public function mainTeacher(): ?User
    {
        $teachers = $this->getTeachersAttribute();

        return User::with(['employee.position', 'resume'])->find(($teachers[array_key_first($teachers)]['id'] ?? null));
    }

    public function allFacultyMembersExceptsMainTeacher(): array
    {
        $teachers = $this->getTeachersAttribute();
        $mentors = $this->getMentorsAttribute();

        if (isset($teachers[array_key_first($teachers)])) {
            unset($teachers[array_key_first($teachers)]);
        }

        $faculty = [];
        foreach ($teachers as $teacher) {
            if (is_null($teacher) or empty($teacher)) {
                continue;
            }
            $teacher = Faculty::with(['user.resume'])->where('user_id', $teacher['id'])->first();
            if (is_null($teacher) or empty($teacher)) {
                continue;
            }
            $faculty[] = $teacher;
        }

        foreach ($mentors as $mentor) {
            if (is_null($mentor) or empty($mentor)) {
                continue;
            }

            $mentor = Faculty::with(['user.resume'])->where('user_id', $mentor)->first();
            if (is_null($mentor) or empty($mentor)) {
                continue;
            }

            $faculty[] = $mentor;
        }

        return $faculty;
    }

    public function remove()
    {
        if ($this->enrollments->count() > 0) {
            ProductApplicationException::couldNotDeleteProductBecauseOfActiveShare();
        }
        $this->delete();
    }

    public function isPurchasable(): bool
    {
        return $this->status != ProductStatus::InProgress;
    }

    public function isCompleted(): bool
    {
        return $this->status == ProductStatus::Completed || $this->status == ProductStatus::Archived;
    }

    public function isOnSale(): bool
    {
        return intval($this->attributes['is_on_sale']) > 0;
    }

    public function privatePaymentPlans()
    {
        return $this->paymentPlans->where('is_global', 0);
    }

    public function paymentPlanWithMaxDiscount()
    {
        return $this->paymentPlans->where('is_global', 1)->where('installment_count', 1)->sortBy('price_distance')->first();
    }

    public function activePaymentPlanWithMaxDiscount()
    {
        $plan = $this->paymentPlans->where('is_global', 1)->where('installment_count', 1)->sortBy('price_distance')->first();
        return $plan->disabled ? null : $plan;
    }

    public function hasInstallmentPlan()
    {
        return $this->paymentPlans->where('installment_count', '>', 1)->count();
    }

    public function isFree(): bool
    {
        return $this->price == 0;
    }

    public function isNotFree(): bool
    {
        return !$this->isFree();
    }

    public function canBeDemoed(): bool
    {
        return $this->demo_items > 0;
    }

    public function cantBeDemoed(): bool
    {
        return !$this->canBeDemoed();
    }

    public function lastItemOrderPosition()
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

        $chapterItems = $allItems->whereIn('type', [ProductItemType::Chapter, ProductItemType::Heading]);
        $organizedChapters = [];
        foreach ($chapterItems as $chapter) {
            $organizedChapters[$chapter->id] = $chapter;
        }
        foreach ($organizedChapters as $chapter) {
            $chapterChildren = [];
            foreach ($allItems as $item) {
                if ($item->parent_id == $chapter->id)
                    $chapterChildren[] = $item;
            }
            $chapter->children = $chapterChildren;
        }

        return $organizedChapters;
    }

    public function isStarted(): bool
    {
        $today = Carbon::now();
        return $today->gte($this->starts_at);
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
        $existedEnrollment = Enrollment::exists($user->id, $this->id);
        if ($existedEnrollment) {
            return $this->id;
        }
        Enrollment::free($this, $user, true)->save();

        return $this->id;
    }

    public function addMentor(int $mentorId): void
    {
        $faculty = $this->faculty ?? [];

        if (in_array($mentorId, $faculty['mentors'] ?? [])) {
            throw ProductApplicationException::mentorAlreadyExists();
        }

        $faculty['mentors'][] = $mentorId;

        $this->attributes['faculty'] = json_encode($faculty);

        $this->save();
    }

    public function removeMentor(int $mentorId)
    {
        $faculty = $this->faculty ?? [];

        if (!in_array($mentorId, $faculty['mentors'] ?? [])) {
            throw ProductApplicationException::mentorDoesNotExists();
        }
        $faculty['mentors'] = array_diff($faculty['mentors'], [$mentorId]);

        $this->attributes['faculty'] = json_encode($faculty);

        $this->save();
    }

    public function nextChapter(ProductItem $productItem)
    {
        return $this->items()
            ->withCount(['publishedChildren'])
            ->where('type', ProductItemType::Chapter)
            ->where('order', '>', $productItem->order)
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->having('published_children_count', '>', 0)
            ->first();
    }

    public function prevChapter(ProductItem $productItem)
    {
        return ProductItem::query()
            ->withCount(['publishedChildren'])
            ->where('product_id', $productItem->product_id)
            ->where('type', ProductItemType::Chapter)
            ->where('order', '<', $productItem->order)
            ->whereNotNull('published_at')
            ->orderByDesc('order')
            ->having('published_children_count', '>', 0)
            ->first();
    }

    public function nextItem(ProductItem $productItem)
    {
        $nextItem = ProductItem::query()
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('product_id', $productItem->product_id)
            ->where('order', '>', $productItem->order)
            ->orderBy('order')
            ->whereNotNull('published_at')
            ->first();

        if (!$nextItem) {
            $nextChapter = $this->nextChapter($productItem);
            if (!$nextChapter) {
                // get first item of current chapter when next chapter doesn't exist.
                /* @var ProductItem $currentChapter */
                $currentChapter = ProductItem::query()
                    ->where('type', '=', ProductItemType::Chapter)
                    ->where('id', '=', $productItem->parent_id)
                    ->whereNotNull('published_at')
                    ->orderBy('order')
                    ->first();

                return $currentChapter->firstItemOfChapter();
            }
            $nextItem = $nextChapter->firstItemOfChapter();
        }

        return $nextItem;
    }

    public function prevItem(ProductItem $productItem)
    {
        return ProductItem::query()
            ->where('product_id', $productItem->product_id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->where('order', '<', $productItem->order)
            ->whereNotNull('published_at')
            ->orderByDesc('order')
            ->first();
    }

    public function itemsCount(string $itemType)
    {
        // TODO: cache results
        $product_item_types = $this->items->groupBy(function ($item, $key) {
            return $item->type->key();
        })->map(function ($item, $key) {
            return count($item);
        })->toArray();
        return array_key_exists($itemType, $product_item_types) ? $product_item_types[$itemType] : 0;
    }

    public function firstItem($type = null)
    {
        if (is_null($type))
            $type = ProductItemType::Video;
        return $this->items->where('type', $type)->sortBy('order')->first();
    }

    /*Accessors*/
    public function getPublishedItemsCountAttribute()
    {
        return $this->publishedItems()->count();
    }

    public function getPersonasDetailAttribute()
    {
        $personaIds = json_decode($this->attributes['persona_ids'] ?? '', true) ?? [];

        return Persona::findMany($personaIds)->toArray();
    }

    public function getTotalAttachmentsDurationsAttribute($value)
    {
        return json_decode($this->attributes['meta'] ?? '', true)['attachment_duration_sum'] ?? 0;
    }

    public function getOverallReviewAttribute($value)
    {
        $rate = json_decode($this->attributes['meta'] ?? '', true)['review_rate_avg'] ?? 0;
        return ceil(round($rate, 1));
    }

    public function setOverallReviewAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true);

        $meta['review_rate_avg'] = ceil(round($value, 1));

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getGiftProductsIdsAttribute(): array
    {
        return array_merge($this->gift_products['products'] ?? [], $this->gift_products['product_item'] ?? []);
    }

    public function getMentorsAttribute()
    {
        return json_decode($this->attributes['mentors'] ?? '', true) ?? [];
    }

    public function getInterviewersAttribute()
    {
        return User::whereIn('id', $this->interviewer_ids)->get();
    }

    public function getTeacherIdsAttribute(): array
    {
        return $this->faculty['teachers'] ?? [];
    }

    public function setBannerUrlAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['banner_url'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getBannerUrlAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['banner_url']['url'] ?? '';
    }

    public function getBannerUrlTitleAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['banner_url']['title'] ?? '';
    }

    public function setCatalogueUrlAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['catalogue_url'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getCatalogueUrlAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['catalogue_url']['url'] ?? '';
    }

    public function getCatalogueUrlTitleAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['catalogue_url']['title'] ?? '';
    }

    public function setIntroVideoAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['intro_video'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getIntroVideoAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['intro_video']['url'] ?? '';
    }

    public function getIntroVideoTitleAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['intro_video']['title'] ?? '';
    }

    public function setColorAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['color'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getColorAttribute()
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['color'] ?? '';
    }

    public function getIconAttribute()
    {
        return $this->payload['icon_single_color'] ?? asset('img/lms/default-icon.svg');
    }

    public function setIconSingleColorAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['icon_single_color'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getIconSingleColorAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['icon_single_color'] ?? '';
    }

    public function setIconMultiColorAttribute($value)
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        $meta['icon_multi_color'] = $value;

        $this->attributes['meta'] = json_encode($meta);
    }

    public function getIconMultiColorAttribute(): string
    {
        $meta = json_decode($this->attributes['meta'] ?? '', true) ?? [];

        return $meta['icon_multi_color'] ?? '';
    }

    public function getChaptersAttribute(): Collection
    {
        $items = $this->items->sortBy('order')->groupBy('parent_id');
        if ($items->count() == 0) {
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
            ProductStatus::Completed->value => '<span class="row-status text-success">تکمیل شده</span>',
            ProductStatus::Archived->value => '<span class="row-status text-danger">آرشیو شده</span>',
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
        return site_url("p/$this->id");
    }

    public function getTitleEnAttribute(): string
    {
        return strtolower(str_replace('-', ' ', $this->slug));
    }

    public function getTitleShortAttribute(): string
    {
        return strtok($this->title, '(');
    }

    public function getEnrollmentsCountAttribute(): int
    {
        return Enrollment::where('entity_type', 'lms_products')->where('entity_id', $this->id)->count();
    }

    public function getEnrollmentsCountInPersianAttribute(): string
    {
        return Lang::toPersian(number_format($this->getEnrollmentsCountAttribute()));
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

    public function getTeachersAttribute(): array
    {
        return json_decode($this->attributes['teachers'] ?? '', true) ?? [];
    }

    public function getTeachersIdAttribute(): array
    {
        $teachers = json_decode($this->attributes['teachers'] ?? '', true) ?? [];

        return collect($teachers)->pluck('id')->toArray();
    }

    public function getTeachersShareAttribute(): array
    {
        $teachers = json_decode($this->attributes['teachers'] ?? '', true) ?? [];

        return collect($teachers)->pluck('share')->toArray();
    }

    public function getChaptersCountAttribute()
    {
        return ProductItem::query()
            ->where('product_id', $this->id)
            ->where('type', ProductItemType::Chapter)
            ->whereNotNull('published_at')
            ->count();
    }

    public function getAllChaptersCountAttribute()
    {
        return ProductItem::query()
            ->where('product_id', $this->id)
            ->where('type', ProductItemType::Chapter)
            ->count();
    }

    public function getItemsCountAttribute()
    {
        return ProductItem::query()
            ->where('product_id', $this->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->count();
    }

    public function getAllItemsCountAttribute()
    {
        return ProductItem::query()
            ->where('product_id', $this->id)
            ->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->count();
    }

    public function getAttachmentDurationSumAttribute()
    {
        return (json_decode($this->meta ?? '', true) ?? [])['attachment_duration_sum'] ?? 0;
    }

    public function getScreenUrlAttribute(): string
    {
        return route('course.start', $this->slug);
    }

    public function getChaptersUrlAttribute(): string
    {
        return route('course.chapters', $this->slug);
    }

    /*Relations*/
    public function scopeCourses($query)
    {
        return $query->whereIn('type', [
            ProductType::OnlineCourse,
            ProductType::OnlineWebinar,
            ProductType::SubscriptionChannel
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

    public function scopeSearch(Builder $query, ?string $searchKey, bool $inClient = false)
    {
        return $query->when($searchKey, function (Builder $query) use ($searchKey, $inClient) {
            $query
                ->when(!$inClient, function (Builder $query) use ($searchKey) {
                    $query->where('id', '=', $searchKey);
                })
                ->orWhere('slug', 'like', "%$searchKey%")
                ->orWhere('title', 'like', "%$searchKey%")
                ->orWhere('supertype', $searchKey)
                ->orWhere('stream_service', 'like', "%$searchKey%")
                ->orWhere('price', 'like', "%$searchKey%")
                ->orWhere('age_range', 'like', "%$searchKey%");
        });
    }

    public function paymentPlans(): HasMany
    {
        return $this->hasMany(\App\Modules\LMS\Entities\Product\PaymentPlan::class, 'product_id');
    }

    public function publishedItems(): HasMany
    {
        return $this->items()->whereNotNull('published_at');
    }

    public function terms(): MorphToMany
    {
        return $this->morphToMany(Term::class, 'entity', 'termmables')->withPivot(['is_main', 'term_type']);
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class, 'product_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProductItem::class);
    }

    public function enrollments(): MorphMany
    {
        return $this->morphMany(Enrollment::class, 'entity');
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'entity');
    }

    public function getCategoryAttribute()
    {
        return $this->terms->where('id', ($this->attributes['category_id'] ?? null))->first() ?? null;
    }
}
