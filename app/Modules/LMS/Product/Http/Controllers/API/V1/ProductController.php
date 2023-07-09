<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Lang;
use App\Core\General\Utilities\PercentageCalculation;
use App\Core\SuperType\Entities\SuperType;
use App\Core\Term\Enums\TermType;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Product\DTOs\UpdateProductDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Validators\Product\UpdateOrCreateProductValidator;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    private array $terms = [];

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
        $productsFilter = new ProductsFilter();
        $productItemsFiler = new ProductItemsFilter();

        $products = $productsFilter
            ->applyRequestFilters($request)
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->orderBy('created_at', 'desc')
            ->get();

        $products->each(function ($product) {
            $product->item_type = 'product';
        });

        $productItems = $productItemsFiler
            ->search($request->get('s'))
            ->superType($request->get('supertype'))
            ->chapters($request->get('with_chapter') ?? false)
            ->orderBy('lms_product_items.created_at', 'desc')
            ->get();

        $productItems->each(function ($productItem) {
            $productItem->item_type = 'product_item';
        });


        return JsonResponse::success('', array_merge($products->toArray(), $productItems->toArray()));
    }

    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $productsFilter = new ProductsFilter();
        $products = $apiDto->filterInstance($productsFilter);

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        }

        $products = $products->where('status', ProductStatus::Completed)->where('is_on_sale', 1);

        if ($request->has('count') and !is_null($request->get('count'))) {
            $products = $products->take($request->get('count'))->get();
        } else {
            $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());
        }

        $products = $products->each(function ($product) {
            $product->total_duration = $product->total_attachments_durations;
            $product->overall_review = ceil($product->overall_review);
            $product->enrollments_count = $product->enrollments_count;
            $product->persona = $product->personas_detail;
            $product->items_count = $product->published_items_count;

            return $product;
        });

        return JsonResponse::success('', ($products?->toArray() ?? []));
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
        $productEditorController = new ProductEditorController();
        $chapters = $productEditorController->getAllItemsAsFlat($product, [
            ProductItemType::Chapter,
            ProductItemType::Contest,
            ProductItemType::Assessment
        ], true, ($request->has('with') ? json_decode($request->get('with')) : []));

        unset($chapters['stats']);

        foreach ($chapters['items'] as $key => $chapter) {
            $productItemsCount = count($chapter['items']);
            if (auth('sanctum')->user()) {
                $chapterItemLogsCount = EnrollmentLog::query()
                    ->where('user_id', auth('sanctum')->user()->id)
                    ->whereIn('product_item_id', collect($chapter['items'])->pluck('id')->toArray())
                    ->count();
                $chapters['items'][$key]['progress_percent'] = PercentageCalculation::twoNumber($chapterItemLogsCount, $productItemsCount);
            }
            $chapterItemsAttachmentsDuration = 0;

            foreach ($chapter['items'] as $itemKey => $item) {

                $attachmentIds = \App\Core\Attachment\Entities\HasAttachment::where('entity_type', 'lms_product_items')
                    ->where('entity_id', $item['id'])
                    ->pluck('attachment_id')->toArray();

                $currentItemAttachmentDuration = Attachment::findMany($attachmentIds)->sum('duration');
                $chapterItemsAttachmentsDuration += $currentItemAttachmentDuration;
                $chapters['items'][$key]['items'][$itemKey]['attachment_duration_sum'] = $currentItemAttachmentDuration;
            }

            $chapters['items'][$key]['items_count'] = $productItemsCount;
            $chapters['items'][$key]['attachment_duration_sum'] = $chapterItemsAttachmentsDuration;
        }

        return JsonResponse::success('', $chapters);
    }

    public function getChapterStats(Request $request, Product $product, ProductItem $productItem)
    {
        try {
            $userId = $request->user()->id;
            $enrollment = Enrollment::findByUserAndProduct($userId, $product->id);
            if (is_null($enrollment)) {
                throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
            }

            $enrollmentLogs = collect();

            $chapterItems = $product
                ->items()
                ->where('parent_id', $productItem->id)
                ->get()
                ->each(function ($item) use ($userId, $enrollment, $enrollmentLogs) {
                    $enrollmentLogs->push(
                        EnrollmentLog::where('user_id', $userId)
                            ->where('product_item_id', $item->id)
                            ->where('enrollment_id', $enrollment->id)
                            ->first()
                    );
                });
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        $enrollmentLogs = $enrollmentLogs->reject(function ($value) {
            return $value === null;
        });

        $stats = [
            'chapter_complete_percentage' => PercentageCalculation::twoNumber($enrollmentLogs->count(), $chapterItems->count())
        ];

        return JsonResponse::success('', $stats);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/items",
     *     summary="Get product's items",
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
    public function items(Request $request, Product $product)
    {
        $chapters = $product->organizedChapters();

        return JsonResponse::success('', $chapters);
    }

    public function plans(Request $request)
    {
        $user = $request->user()->id;
        if (!$user->isTeamMember()) {
            return JsonResponse::forbidden('شما به این بخش دسترسی ندارید');
        }

        $keyword = $request->get('query') ?? '!!!';

        $plans = \App\Modules\LMS\Http\Controllers\API\V1\PaymentPlan::where('is_global', 0)->get();
        $result = [];
        foreach ($plans as $plan) {
            $type = ($plan->installment_count > 1) ? "اقساطی (" . Lang::toPersian($plan->installment_count) . " قسط)" : 'نقدی';
            $title = "$type: {$plan->product->title_short} " . Lang::toPersianPrice($plan->finalPrice);
            if (str_contains($title, $keyword))
                $result[] = ['id' => $plan->id, 'name' => $title, 'text' => $title];
        }

        return JsonResponse::success('', $result);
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
                } else {
                    $product = $this->updateProduct($request, $productInfo);
                }
                $product->terms()->sync($this->terms);
                return JsonResponse::success('با موفقیت انجام شد');
            });
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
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

    public function find(Request $request, $id)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $productsFilter = new ProductsFilter();
        $product = $productsFilter
            ->with($apiDTO->getWith())
            ->cloneQuery()
            ->orWhere('slug', $id)
            ->orWhere('id', $id)
            ->first();

        $product->total_duration = $product->total_attachments_durations;
        $product->overall_review = ceil($product->overall_review);
        $product->enrollments_count = $product->enrollments_count;
        $product->persona = $product->personas_detail;
        $product->items_count = $product->published_items_count;

        return JsonResponse::success('', ($product?->toArray() ?? []));
    }

    public function param(Request $request)
    {
        $exceptList = ['with', 'per_page', 'page', 'categories', 'order-by', 'persona', 'product_type', 's'];
        $products = (new ProductsFilter())
            ->with($request->get('with') ?? [])
            ->search($request->get('s'))
            ->queryParams($request->except($exceptList) ?? [])
            ->terms($request->get('categories'))
            ->filter(['persona' => $request->get('persona'), 'product_type' => $request->get('product_type')]);

        if ($request->has('order-by')) {
            $products = $products->orderBy($request->get('order-by'), $request->get('dir') ?? 'asc');
        }

        $products = $products->cloneQuery()
            ->where('is_on_sale', 1)
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        $products = $products->each(function ($product) {
            $product->total_duration = $product->total_attachments_durations;
            $product->overall_review = ceil($product->overall_review);
            $product->enrollments_count = $product->enrollments_count;
            $product->persona = $product->personas_detail;
            $product->items_count = $product->published_items_count;

            return $product;
        });

        return JsonResponse::success('', ($products?->toArray() ?? []));
    }

    public function getNextItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::find($productItemId);
        if ($productItem->type == ProductItemType::Chapter) {
            return JsonResponse::success('', $product->nextChapter($productItem)?->toArray() ?? []);
        } else {
            return JsonResponse::success('', $product->nextItem($productItem)?->toArray() ?? []);
        }
    }

    public function getPrevItem(Request $request, Product $product, $productItemId)
    {
        $productItem = ProductItem::find($productItemId);
        if ($productItem->type == ProductItemType::Chapter) {
            return JsonResponse::success('', $product->prevChapter($productItem)?->toArray() ?? []);
        } else {
            return JsonResponse::success('', $product->prevItem($productItem)?->toArray() ?? []);
        }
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
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $pagedData = $productsByBestSellOrder->slice(($currentPage - 1) * $perPage)->take($perPage);
        $paginator = new LengthAwarePaginator(
            $pagedData,
            $productsByBestSellOrder->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );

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
        ]);
        return $product;
    }
}
