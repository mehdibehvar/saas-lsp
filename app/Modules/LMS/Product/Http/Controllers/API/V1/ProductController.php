<?php

namespace App\Modules\LMS\Product\Http\Controllers\API\V1;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Lang;
use App\Core\Platform\Entities\Setting;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Subscription;
use App\Modules\LMS\Product\DTOs\UpdateProductDTO;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Http\Filters\ChaptersFilter;
use App\Modules\LMS\Product\Http\Filters\ProductItemsFilter;
use App\Modules\LMS\Product\Http\Filters\ProductsFilter;
use App\Modules\LMS\Product\Validators\Product\AddChapterValidator;
use App\Modules\LMS\Product\Validators\Product\AddItemValidator;
use App\Modules\LMS\Product\Validators\Product\UpdateOrCreateProductValidator;
use App\Modules\LMS\Product\Validators\Product\UpdateOrdersValidator;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/search",
     *     summary="Search products",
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
        $products = $apiDto->filterInstance(new ProductsFilter());

        if ($request->has('order_by')) {
            $products = $products->orderBy('id', $request->get('order_by'));
        }

        $products = $products->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($products?->toArray() ?? []));
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/chapters",
     *     summary="Get product's chapters",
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
        $chaptersFilter = new ChaptersFilter();
        $chaptersQuery = $chaptersFilter->search($request->get('s'))->cloneQuery();
        $chaptersQueryResult = $chaptersQuery
            ->where('product_id', $product->id)
            ->orderBy('order');
        $headingsQueryResult = ProductItem::where('type', ProductItemType::Heading)->whereNull('root_item');

        $chapters['stats'] = [
            'chapters_count' => $chaptersQueryResult->count(),
            'headings_count' => $headingsQueryResult->count(),
        ];

        $chapters['chapters'] = $chaptersQueryResult->get(['title', 'description', 'order'])->toArray();

        $chapters['headings'] = $headingsQueryResult
            ->get(['id', 'title', 'title as text']);

        return JsonResponse::success('', $chapters);
    }

    /**
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/items",
     *     summary="Get product's items",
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
        $user = UserService::user();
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
     * @OA\Get(
     *     path="/api/v1/lms/product/{product:id}/stats",
     *     summary="Get product's stats",
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "", "data": {"items_count": 100, "students_count": 425, "teachers_count": 3, "sales_sum": 657000000, "length_in_hour": 41, "attachments_count": 71}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function stats(Request $request, Product $product)
    {
        $productItemsCount = $product->items()->count();
        $productStudentCount = $product->enrollments()->groupBy('user_id')->count();
        $productTeachersCount = count($product->teachers);
        $productSalesSum = $product->enrollments()->sum('current_paid');
//        $productKatasCount = $product->items()->kataQuestion()->count();
//        $productQuizzesCount = $product->items()->quizQuestions()->count();
//        $productLengthInHour = $product->items()->with('attachments')->sum('duration');
//        $productAttachmentsCount = $product->items()->with('attachments')->attachments->count();

        return JsonResponse::success('', [
            'items_count' => $productItemsCount,
            'students_count' => $productStudentCount,
            'teachers_count' => $productTeachersCount,
            'sales_sum' => $productSalesSum,
//            'katas_count' => $productKatasCount,
//            'quizzes_count' => $productQuizzesCount,
//            'length_in_hour' => $productLengthInHour,
//            'attachments_count' => $productAttachmentsCount,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/save",
     *     summary="Adds or update a product",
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
     *                     property="lms_product_supertype",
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
     *                 example={"type": "2", "title": "PHP Expert", "age_range": "all", "support_type": "forum", "lms_product_supertype": "technical", "slug": "php-expert", "starts_at": "2023-01-01", "sale_starts_at": "2023-02-02", "access_type": 1, "category_id": 1, "pre_reqs": {{}}, "tags": {{}}, "gift_products": {{}}, "estimated_time": 2133213, "price": 1000000, "banner_file": "file-url", "catalogue_file": "file-url", "status":1, "prepayment": 500000, "installment_count": 2, "demo_items": {{}}, "is_on_sale": "true", "interviewer_ids": {{}}, "requires_crm": true, "teachers": {{}}, }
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
            return JsonResponse::unprocessableEntity('', $addProductValidator->errors());
        }

        $productInfo = $addProductValidator->asDTO();

        try {
            return DB::transaction(function () use ($productInfo, $request) {
                if (!$request->has('product_id')) {
                    Product::new($productInfo)->save();
                } else {
                    $this->updateProduct($request, $productInfo);
                }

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
            $productSuperTypeSetting = json_decode(str_replace('\r', '', Setting::where('key', 'product_product_lms_product_supertype')->first()->options ?? ''), true) ?? [];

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
            ->find($id);

        return JsonResponse::success('', ($product?->toArray() ?? []));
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
            'lms_product_supertype' => $productInfo->getLmsProductSupertype(),
            'starts_at' => $productInfo->getStartsAt(),
            'sale_starts_at' => $productInfo->getSaleStartsAt(),
            'access_type' => ProductAccessType::from($productInfo->getAccessType()),
            'category_id' => $productInfo->getCategoryId(),
            'pre_reqs' => $productInfo->getPreReqs(),
            'tags' => $productInfo->getTags(),
            'gift_products' => $productInfo->getGiftProducts(),
            'estimated_time' => $productInfo->getEstimatedTime(),
            'banner_url' => $productInfo->getBannerFile(),
            'catalogue_url' => $productInfo->getCatalogueFile(),
            'price' => $productInfo->getPrice(),
            'status' => ProductStatus::from($productInfo->getStatus()),
            'demo_items' => $productInfo->getDemoItems(),
            'is_on_sale' => $productInfo->getIsOnSale(),
            'interviewer_ids' => $productInfo->getInterviewerIds(),
            'requires_crm' => $productInfo->getRequiresCrm(),
            'teachers' => $productInfo->getTeachers(),
        ]);
    }
}
