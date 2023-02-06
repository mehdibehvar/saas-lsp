<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Utilities\Lang;
use Core\Mentor\Entities\Mentor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\LMS\DTOs\UpdateProductDTO;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Enums\ProductAccessType;
use Modules\LMS\Enums\ProductItemType;
use Modules\LMS\Enums\ProductStatus;
use Modules\LMS\Enums\ProductType;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Http\Filters\ChaptersFilter;
use Modules\LMS\Validators\Product\AddChapterValidator;
use Modules\LMS\Validators\Product\AddItemValidator;
use Modules\LMS\Validators\Product\UpdateOrCreateProductValidator;
use Modules\LMS\Validators\Product\UpdateOrdersValidator;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $user = UserService::user();

        if ($user->can(['use_crm', 'publish_posts'])) {
            $products = Product::courses()->get(['id', 'title as name', 'title as text']);

        } elseif ($user->is(['teacher', 'mentor'])) {
            $mentorProductIDs = Mentor::where('user_id', $user->id)->pluck('product_id')->toArray();
            $teacherProductIDs = Product::whereJsonContains('teachers', [$user->id])->pluck('id')->toArray();
            $products = Product::whereIn('id', array_merge($mentorProductIDs, $teacherProductIDs))->get(['id', 'title as name', 'title as text']);

        } elseif ($user->isTeamMember()) {
            $products = Product::courses()->get(['id', 'title as name', 'title as text']);

        } else {
            $productIDs = Enrollment::query()
                ->where('user_id', $user->id)
                ->pluck('product_id')
                ->toArray();

            $products = Product::query()
                ->whereIn('id', $productIDs)
                ->get(['id', 'title as name', 'title as text']);

        }

        return JsonResponse::success('', $products->toArray());
    }

    public function chapters(Request $request, Product $product)
    {
        $chaptersFilter = new ChaptersFilter();
        $chaptersQuery = $chaptersFilter->search($request->get('s'))->cloneQuery();
        $chapters = $chaptersQuery
            ->where('product_id', $product->id)
            ->orderBy('order')
            ->get(['title', 'description', 'order'])
            ->toArray();

        return JsonResponse::success('', $chapters);
    }

    public function items(Request $request, Product $product)
    {
        $product = Product::with('items')->where('id', $product->id)->first();

        /*        $items = [];
                if (isset($product->chapters['roots'])) {
                    foreach ($product->chapters["roots"] as $chapter) {
                        if ($chapter->type == ProductItemType::Heading) {
                            $items[$chapter->id] = $chapter;
                        } else {
                            if (isset($product->chapters[$chapter->id])) {
                                foreach ($product->chapters[$chapter->id] as $item) {
                                    $items[$chapter->id][] = $item->title;
                                }
                            }
                        }
                    }
                }*/

        /*$chapters = ProductItem::where('type', ProductItemType::Chapter)
            ->whereNull('root_item')
            ->whereNull('parent_id')
            ->get();

        return ChaptersResource::collection($chapters);*/

        return JsonResponse::success('', $product->toArray());
    }

    public function onlineOldCourses(Request $request)
    {
        $keyword = $request->get('query') ?? '!!!';
        $courses = DB::table('lo7l_sl_courses')
            ->where('title', 'like', "%$keyword%")
            ->get(['id', 'title'])
            ->toArray();

        return JsonResponse::success('', $courses);
    }

    public function plans(Request $request)
    {
        $user = UserService::user();
        if (!$user->isTeamMember()) {
            return JsonResponse::forbidden('شما به این بخش دسترسی ندارید');
        }

        $keyword = $request->get('query') ?? '!!!';

        $plans = PaymentPlan::where('is_global', 0)->get();
        $result = [];
        foreach ($plans as $plan) {
            $type = ($plan->installment_count > 1) ? "اقساطی (" . Lang::toPersian($plan->installment_count) . " قسط)" : 'نقدی';
            $title = "$type: {$plan->product->title_short} " . Lang::toPersianPrice($plan->finalPrice);
            if (str_contains($title, $keyword))
                $result[] = ['id' => $plan->id, 'name' => $title, 'text' => $title];
        }

        return JsonResponse::success('', $result);
    }

    public function sort(Request $request, Product $product)
    {
        $updateOrdersValidator = UpdateOrdersValidator::fromRequest($request->all());
        if ($updateOrdersValidator->hasErrors() or $updateOrdersValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $updateOrdersValidator->errors());
        }

        foreach ($updateOrdersValidator->get('items') as $position => $productItemId) {
            ProductItem::query()
                ->where('product_id', $product->id)
                ->where('id', $productItemId)
                ->update(['order' => intval($position) + 1]);
        }

        if ($updateOrdersValidator->get('item_id') && $updateOrdersValidator->get('new_chapter_id')) {
            ProductItem::find($updateOrdersValidator->get('item_id'))
                ->update(['parent_id' => $updateOrdersValidator->get('new_chapter_id')]);
        }

        return JsonResponse::success('اطلاعات با موفقیت به روز رسانی شد');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/chapter",
     *     summary="Adds a new chapter",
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
     *                     property="description",
     *                     type="string"
     *                 ),
     *                 example={"type": "2", "title": "New episode", "description": "This is a new episode"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت ایجاد گردید", "data": ""}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addChapter(Request $request, Product $product)
    {
        $addChapterValidator = AddChapterValidator::fromRequest($request->all());
        if ($addChapterValidator->hasErrors() or $addChapterValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $addChapterValidator->errors());
        }

        $orderValue = $product->items->max('order') + 1;

        $finialAssessmentChapterExists = ProductItem::where('product_id', $product->id)->whereIn('type', [ProductItemType::Assessment, ProductItemType::Contest])->first();
        if ($addChapterValidator->get('type') == ProductItemType::Assessment->value and $finialAssessmentChapterExists) {
            return JsonResponse::forbidden('سرفصل آزمون پایانی وجود دارد');
        }

        $type = $addChapterValidator->get('type') ?
            ProductItemType::from($addChapterValidator->get('type')) :
            ProductItemType::Chapter;

        $params = [
            'type' => $type,
            'title' => $addChapterValidator->get('title'),
            'order' => $orderValue,
            'creator_id' => UserService::userId(),
            'description' => $addChapterValidator->get('description'),
            'is_wrapper' => 1,
        ];

        $productItem = $product->items()->create($params);
        if ($productItem) {
//            $this->addDefaultItemsIfItIsAssessment($request, $product, $productItem, $type);
            return JsonResponse::successfullyCreated('با موفقیت ایجاد گردید');
        }

        return JsonResponse::serviceUnavailable('خطایی در ایجاد بخش اتفاق افتاده است');
    }

    /**
     * @OA\Post(
     *     path="/api/v1/lms/product/{product:id}/item",
     *     summary="Adds a new item",
     *     @OA\RequestBody(
     *         @OA\MediaType(
     *             mediaType="application/json",
     *             @OA\Schema(
     *                 @OA\Property(
     *                     property="chapter_id",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="type",
     *                     type="int"
     *                 ),
     *                 @OA\Property(
     *                     property="title",
     *                     type="int"
     *                 ),
     *                 example={"type": "2", "title": "New episode", "description": "This is a new episode"}
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="OK",
     *         @OA\JsonContent(
     *             @OA\Examples(example="result", value={"success": true, "message": "با موفقیت ایجاد گردید", "data": {"title": "", "description": "", "type": ""}}, summary="An result object."),
     *         )
     *     )
     * )
     */
    public function addItem(Request $request, Product $product)
    {
        $addItemValidator = AddItemValidator::fromRequest($request->all());
        if ($addItemValidator->hasErrors() or $addItemValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity('', $addItemValidator->errors());
        }

        $chapter = ProductItem::find($addItemValidator->get('chapter_id'));
        if (in_array($chapter->type, [ProductItemType::Contest, ProductItemType::Assessment])) {
            $nextItemOrder = ProductItem::where('parent_id', $chapter->id)->count();
            if ($nextItemOrder > 0) {
                $nextItemOrder += 1;
            }
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'creator_id' => UserService::userId(),
                'parent_id' => intval($chapter->id),
                'order' => $nextItemOrder,
            ]);
        } else {
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'creator_id' => UserService::userId(),
                'parent_id' => intval($addItemValidator->get('chapter_id'))
            ]);
        }

        $product->items()->save($productItem);
        Enrollment::updateMainItemsCount($product);

        return JsonResponse::successfullyCreated('با موفقیت اضافه شد', [
            'title' => $productItem->title,
            'description' => $productItem->description,
            'type' => $productItem->type->name
        ]);
    }

    public function stats(Request $request)
    {

    }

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
            'tsf' => $productInfo->getTsf(),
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
