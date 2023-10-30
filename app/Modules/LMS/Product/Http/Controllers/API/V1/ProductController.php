<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Paginator;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Enums\TermType;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\DTOs\UpdateProductDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Events\ProductCreated;
use App\Modules\LMS\Product\Events\ProductUpdated;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Http\Resources\ChapterResourceCollection;
use App\Modules\LMS\Product\Http\Resources\ChapterWithUserDataResource;
use App\Modules\LMS\Product\Services\ProductItemLockService;
use App\Modules\LMS\Product\Services\ProductRichCollector;
use App\Modules\LMS\Product\Services\UserProductService;
use App\Modules\LMS\Product\Validators\Product\ChapterValidator;
use App\Modules\LMS\Product\Validators\Product\UpdateOrCreateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Sentry\Laravel\Integration;

class ProductController extends Controller
{
    private array $terms = [];
    private ProductRichCollector $productRichCollector;
    private ProductItemLockService $productItemLockService;
    private UserProductService $userProductService;

    public function __construct()
    {
        $this->productRichCollector = new ProductRichCollector();
        $this->productItemLockService = new ProductItemLockService();
        $this->userProductService = new UserProductService();
    }

    public function rich(Request $request)
    {
        $methods = $request->get('methods');

        if (is_null($methods)) {
            return JsonResponse::notFound('هیچ متدی انتخاب نشده است');
        }

        try {
            foreach ($methods as $methodName => $methodArgs) {
                if (method_exists($this->productRichCollector, Str::camel($methodName))) {
                    if (str_ends_with($methodArgs, '%')) {
                        $methodArgs = json_decode(rtrim($methodArgs, '%'), true);
                    } else {
                        $methodArgs = json_decode($methodArgs, true);
                    }

                    $this->productRichCollector->{Str::camel($methodName)}($request, $methodArgs);
                }
            }
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }


        return JsonResponse::success('', $this->productRichCollector->result());
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/search",
     *     summary="Search products",
     *     tags={"Product"},
     *     @OA\Property(
     *            property="s",
     *            type="string"
     *        ),
     *     @OA\Property(
     *            property="supertype",
     *            type="string"
     *        ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function search(Request $request)
    {
        $products = (new ProductsFilter())
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->onSale()
            ->orderByDesc('created_at')
            ->get();

        $products->each(function ($product) {
            $product->item_type = 'product';
        });

        $productItems = (new ProductItemsFilter())
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->type($request->get('type'))
            ->chapters($request->get('with_chapter') ?? false)
            ->orderByDesc('lms_product_items.created_at')
            ->get();

        $productItems->each(function ($productItem) {
            $productItem->item_type = 'product_item';
        });

        return JsonResponse::success('', array_merge($products->toArray(), $productItems->toArray()));
    }

    public function list(Request $request)
    {
        $this->productRichCollector->list($request);

        return JsonResponse::success('', $this->productRichCollector->result('list'));
    }

    public function find(Request $request, $id)
    {
        $this->productRichCollector->find($request, [
            'id' => $id,
        ]);

        return JsonResponse::success('', $this->productRichCollector->result('find'));
    }

    public function param(Request $request)
    {
        $this->productRichCollector->param($request);

        return JsonResponse::success('', $this->productRichCollector->result('param'));
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/chapters",
     *     summary="Get product's chapters",
     *     tags={"Product"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {{"stats": {"chapters_count": 1, "headings_count": 1}, "chapters": {{"title": "test", "description": "test description", "order": 1}}, "headings": {{"title": "test", "description": "test description", "order": 1}}}}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function chapters(Request $request, Product $product)
    {
        $this->productRichCollector->chapters($request, [
            'product_id' => $product->id,
            'with' => $request->get('with')
        ]);

        return JsonResponse::success('', $this->productRichCollector->result('chapters'));
    }

    public function chaptersWithUserData(Request $request, Product $product)
    {
        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (!$enrollment) {
            JsonResponse::forbidden('شما به این محصول دسترسی ندارید');
        }

        $productItemLockService = new ProductItemLockService();

        $chapters = ProductItem::query()
            ->with([
                'publishedChildren.enrollmentLog' => fn($query) => $query->where('user_id', UserService::userId())
                    ->where('enrollment_id', $enrollment->id)
            ])
            ->withCount(['publishedChildren'])
            ->where('product_id', $product->id)
            ->whereIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
            ->whereNotNull('published_at')
            ->orderBy('order')
            ->get();

        foreach ($chapters as $key => $chapter) {
            if ($chapter->type == ProductItemType::Chapter and $chapter->published_children_count == 0) {
                $chapters->forget($key);
            }

            $chapter->progress_percent = $chapter->userChapterProgressPercent($enrollment->id);
            $chapter->completed_items = $chapter->userCompletedChapterItems($enrollment->id);
            $chapter->locked = $productItemLockService->isLock($enrollment, $chapter);

            $chapter->publishedChildren->each(function ($item) use ($enrollment, $productItemLockService) {
                $item->locked = $productItemLockService->isLock($enrollment, $item);
            });
        }

        $chapters = ChapterWithUserDataResource::collection($chapters);

        return JsonResponse::success('', $chapters->toArray($request));
    }

    public function chapter(Request $request, Product $product, $chapterId)
    {
        $chapterValidator = ChapterValidator::fromRequest($request->all());
        if ($chapterValidator->hasErrors() or $chapterValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($chapterValidator->errorsForApi()[0]);
        }

        $with = array_unique(array_merge(['publishedChildren', 'publishedChildren.attachments', 'attachments'], $chapterValidator->getWith()));

        $chapter = ProductItem::query()->with($with)->find($chapterId);
        if (!$chapter) {
            return JsonResponse::notFound('سرفصل پیدا نشد');
        }

        if ($this->userProductService->getEnrollment($chapter, UserService::user())) {
            return JsonResponse::success('', (new ChapterResourceCollection($chapter))->toArray($request));
        }

        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if (!$enrollment) {
            return JsonResponse::forbidden('دسترسی ندارید');
        }

        $chapter->publishedChildren->each(function ($item) use ($enrollment) {
            $item->locked = $this->productItemLockService->isLock($enrollment, $item);
        });

        return JsonResponse::success('', (new ChapterResourceCollection($chapter))->toArray($request));
    }

    public function chapterStats(Request $request, Product $product, $productItem)
    {
        try {
            $this->productRichCollector->chapterStats($request, [
                'product_id' => $product,
                'chapter_id' => $productItem,
            ]);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('', $this->productRichCollector->result('chapter_stats'));
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/save",
     *     summary="Adds or update a product",
     *     tags={"Product"},
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="age_range",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="support_type",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="supertype",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="slug",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="starts_at",
     *                     type="date"
     *                 ),
     *                 @OA\Property(
     *                     property="sale_starts_at",
     *                     type="date"
     *                 ),
     *                 @OA\Property(
     *                     property="access_type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="category_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="pre_reqs",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="tags",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="gift_products",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="estimated_time",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="price",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="banner_file",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="catalogue_file",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="status",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="prepayment",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="installment_count",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="demo_items",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="is_on_sale",
     *                     type="bool"
     *                 ),
     *                 @OA\Property(
     *                     property="interviewer_ids",
     *                     type="string"
     *                 ),
     *                 @OA\Property(
     *                     property="requires_crm",
     *                     type="bool"
     *                 ),
     *                 @OA\Property(
     *                     property="teachers",
     *                     type="string"
     *                 ),
     *                 example={"type": "2", "title": "PHP Expert", "age_range": "all", "support_type": "forum", "supertype": "technical", "slug": "php-expert", "starts_at": "2023-01-01", "sale_starts_at": "2023-02-02", "access_type": 1, "category_id": 1, "pre_reqs": {{}}, "tags": {{}}, "gift_products": {{}}, "estimated_time": 2133213, "price": 1000000, "banner_file": "file-url", "catalogue_file": "file-url", "status":1, "prepayment": 500000, "installment_count": 2, "demo_items": {{}}, "is_on_sale": "true", "interviewer_ids": {{}}, "requires_crm": true, "teachers": {{}}, }
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت انجام شد", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function save(Request $request)
    {
        $addProductValidator = UpdateOrCreateProductValidator::fromRequest($request->all());
        if ($addProductValidator->hasErrors() or $addProductValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($addProductValidator->errorsForApi()[0]);
        }
        $productInfo = $addProductValidator->asDTO();

        if ($request->has('categories')) {
            $this->prepareTerms(TermType::Category, [$request->get('categories')], $request->get('categories'));
        }
        if ($request->has('tags')) {
            $this->prepareTerms(TermType::Tag, $request->get('tags'));
        }

        try {
            return DB::transaction(function () use ($productInfo, $request) {
                if (!$request->has('product_id')) {
                    $product = Product::new($productInfo);
                    event(new ProductCreated($product, UserService::user()));
                } else {
                    $product = $this->updateProduct($request, $productInfo);
                    event(new ProductUpdated($product, UserService::user()));
                }
                $product->terms()->sync($this->terms);
                return JsonResponse::success('با موفقیت انجام شد');
            });
        } catch (\Exception $exception) {
            Integration::captureUnhandledException($exception);
            return JsonResponse::unprocessableEntity('لطفا مجدد تلاش کنید');
        }
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/super-types",
     *     summary="Get product super types",
     *     tags={"Product"},
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function superTypes(Request $request)
    {
        try {
            $productSuperTypeSetting = SuperType::lms()?->pluck('name_en', 'id')->toArray() ?? [];

            return JsonResponse::success('', $productSuperTypeSetting);
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    public function getNextItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::findOrFail($productItemId);

        if ($productItem->type == ProductItemType::Chapter) {
            $this->productRichCollector->nextChapter($request, [
                'product_id' => $product->id,
                'product_item_id' => $productItem->id,
            ]);

            $result = $this->productRichCollector->result('next_chapter');
        } else {
            $this->productRichCollector->nextItem($request, [
                'product_id' => $product->id,
                'product_item_id' => $productItem->id,
            ]);

            $result = $this->productRichCollector->result('next_item');
        }

        return JsonResponse::success('', $result);
    }

    public function getPrevItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::findOrFail($productItemId);

        if ($productItem->type == ProductItemType::Chapter) {
            $this->productRichCollector->prevChapter($request, [
                'product_id' => $product->id,
                'product_item_id' => $productItem->id,
            ]);

            $result = $this->productRichCollector->result('prev_chapter');
        } else {
            $this->productRichCollector->prevItem($request, [
                'product_id' => $product->id,
                'product_item_id' => $productItem->id,
            ]);

            $result = $this->productRichCollector->result('prev_item');
        }

        return JsonResponse::success('', $result);
    }

    public function getFaculty(Request $request, Product $product)
    {
        //TODO: Avatar
        return JsonResponse::success('', [
            'main_teacher' => $product->mainTeacher(),
            'others' => $product->allFacultyMembersExceptsMainTeacher(),
        ]);
    }

    public function getDemoVideos(Request $request, Product $product)
    {
        $demoVideos = $product
            ->items()
            ->with('attachments')
            ->where('type', ProductItemType::Video)
            ->where('is_demo', 1)
            ->inRandomOrder()
            ->take(($request->get('count') ?? 7))
            ->get()
            ->toArray();

        return JsonResponse::success('', $demoVideos);
    }

    public function prepareTerms(TermType $type, array $terms, string $mainTerm = null): void
    {
        foreach ($terms as $term) {
            $this->terms[] = [
                'term_id' => $term,
                'term_type' => $type->value,
                'is_main' => $mainTerm == $term
            ];
        }
    }

    public function stats(Request $request)
    {
        return JsonResponse::success('', [
            'on_sale_products_count' => Product::where('is_on_sale', 1)->count(),
        ]);
    }

    public function byHighestStudentAmount(Request $request)
    {
        $bestSell = Enrollment::query()
            ->join('lms_products', 'lms_products.id', '=', 'lms_enrollments.entity_id')
            ->where('lms_enrollments.entity_type', 'lms_products')
            ->selectRaw('lms_enrollments.entity_id, count(lms_enrollments.entity_id) as product_enrollment_count')
            ->orderBy('product_enrollment_count', 'desc')
            ->groupBy('lms_enrollments.entity_id')
            ->get()
            ->toArray();

        $productsByBestSellOrder = collect();
        foreach ($bestSell as $item) {
            $product = Product::find($item['entity_id']);
            $product->total_duration = $product->total_attachments_durations;

            $productsByBestSellOrder->push($product);
        }

        $perPage = $request->get('per_page') ?? config('pagination.default_per_page');
        $paginator = Paginator::paginate($productsByBestSellOrder, $perPage);

        return JsonResponse::success('', $paginator->toArray());
    }

    private function updateProduct(Request $request, UpdateProductDTO $productInfo)
    {
        $product = Product::find($request->get('product_id'));
        if (!$product) {
            throw ProductApplicationException::couldNotFindProduct();
        }

        $existProduct = Product::where('id', '!=', $product->id)->where('slug', $productInfo->getSlug())->first();
        if ($existProduct) {
            throw ProductApplicationException::theProductSlugMustBeUnique();
        }

        $product->update([
            'type' => ProductType::from($productInfo->getProductType()),
            'title' => $productInfo->getTitle(),
            'slug' => $productInfo->getSlug(),
            'age_range' => $productInfo->getAgeRange(),
            'support_type' => $productInfo->getSupportType(),
            'supertype' => $productInfo->getSupertype(),
            'starts_at' => $productInfo->getStartsAt(),
            'category_id' => $productInfo->getCategoryId(),
            'pre_reqs' => $productInfo->getPreReqs(),
            'tags' => $productInfo->getTags(),
            'gift_products' => $productInfo->getGiftProducts(),
            'estimated_time' => $productInfo->getEstimatedTime(),
            'price' => $productInfo->getPrice(),
            'status' => ProductStatus::from($productInfo->getStatus()),
            'is_on_sale' => $productInfo->getIsOnSale(),
            'interviewer_ids' => $productInfo->getInterviewerIds(),
            'teachers' => $productInfo->getTeachers(),
            'free_access' => $productInfo->getFreeAccess(),
            'stream_service' => $productInfo->getStreamService(),
            'stream_id' => $productInfo->getStreamId(),
            'is_downloadable' => $productInfo->getIsDownloadable(),
            'required_interview' => $productInfo->getIsRequiredInterview(),
            'sale_days' => $productInfo->getSaleDays(),
            'cycle_days' => $productInfo->getCycleDays(),
            'persona_ids' => $productInfo->getPersonaIds(),
            'community_id' => $productInfo->getCommunityId(),
        ]);
        return $product;
    }
}
