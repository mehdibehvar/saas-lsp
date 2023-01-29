<?php

namespace Modules\LMS\Http\Controllers\Product;

use App\Core\User\Facades\UserService;
use App\Services\Access\AccessService;
use App\Services\Darbaan\DarbaanService;
use App\Services\ResponseFactory\JsonResponse;
use App\Services\ResponseFactory\WebResponse;
use App\Utilities\Ip;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\LMS\DTOs\ProductScreenDTO;
use Modules\LMS\DTOs\UpdateProductDTO;
use Modules\LMS\Entities\Enrollment\ChapterEnrollment;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Entities\Product\ProductItem;
use Modules\LMS\Entities\UserItem\UserItem;
use Modules\LMS\Enums\ProductAccessType;
use Modules\LMS\Enums\ProductItemType;
use Modules\LMS\Enums\ProductStatus;
use Modules\LMS\Enums\ProductType;
use Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Http\Filters\ProductsFilter;
use Modules\LMS\Services\EnrollmentWizard;
use Modules\LMS\Validators\Product\AddChapterValidator;
use Modules\LMS\Validators\Product\AddItemValidator;
use Modules\LMS\Validators\Product\UpdateProductValidator;
use Modules\LMS\Validators\Product\UpdateOrdersValidator;


class ProductController extends Controller
{
    public function list(Request $request)
    {
        $productsFilter = new ProductsFilter();
        $products = $productsFilter
            ->applyRequestFilters($request)
            ->search($request->get('s'))
            ->orderBy('created_at', 'desc')
            ->paginate($request->query->get('page_size') ?? 10);

        return WebResponse::appView('app.product.all-products', compact('products'));
    }

    public function plans(Request $request, Product $product)
    {
        return WebResponse::appView('app.product.forms.payment-plans', compact('product'));
    }

    public function add(Request $request)
    {
        return WebResponse::appView('app.product.forms.product');
    }

    public function edit(Request $request, Product $product)
    {
        return WebResponse::appView('app.product.forms.product', compact('product'));
    }

    public function importChapters(Request $request, Product $product)
    {
        $chapterIds = $request->get('chapters');
        $chapters = ProductItem::whereIn('id', $chapterIds)->get();

        foreach ($chapters as $sourceChapter) {
            $params = [
                'root_item' => $sourceChapter->id,
                'type' => $sourceChapter->type,
                'title' => $sourceChapter->title,
                'order' => $product->items->max('order') + 1,
                'created_by' => $sourceChapter->created_by,
                'description' => $sourceChapter->description
            ];
            $newChapter = $product->items()->create($params);

            $itemOrder = 1;
            foreach ($sourceChapter->items as $sourceItem) {
                $params = [
                    'root_item' => $sourceItem->id,
                    'parent_id' => $newChapter->id,
                    'type' => $sourceItem->type,
                    'title' => $sourceItem->title,
                    'order' => $product->items->max('order') + ($itemOrder++),
                    'created_by' => $sourceItem->created_by,
                    'description' => $sourceItem->description
                ];
                $newItem = $product->items()->create($params);

                foreach ($sourceItem->attachments as $attachment) {
                    $newItem->attachments()->save($attachment);
                }

            }
        }

        return JsonResponse::success('سرفصل ها اضافه شدند');
    }

    public function save(Request $request)
    {
        $addProductValidator = UpdateProductValidator::validateOrFail($request->all());
        $productInfo = $addProductValidator->asDTO();

        try {
            return DB::transaction(function () use ($productInfo, $request) {
                if (!$request->has('product_id')) {
                    Product::forge($productInfo)->save();
                } else {
                    $this->updateProduct($request, $productInfo);
                }

                return JsonResponse::success('با موفقیت انجام شد');
            });
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
    }

    public function productItemsEditor(Request $request, string $slug)
    {
        $product = Product::with('items')->whereSlug($slug)->first();
        if (!$product) {
            throw ProductApplicationException::couldNotFindProduct();
        }

        return WebResponse::appView('app.product.editor.course', compact('product'));

    }

    public function addChapter(Request $request, $slug)
    {
        $addChapterValidator = AddChapterValidator::validateOrFail($request->all());

        $product = Product::whereSlug($slug)->first();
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
            'created_by' => UserService::userId(),
            'description' => $addChapterValidator->get('description'),
            'is_wrapper' => 1,
        ];

        $productItem = $product->items()->create($params);
        if ($productItem) {
            $this->addDefaultItemsIfItIsAssessment($request, $product, $productItem, $type);
            return JsonResponse::success('با موفقیت ایجاد گردید');
        }

        return JsonResponse::serviceUnavailable('خطایی در ایجاد بخش اتفاق افتاده است');
    }

    public function updateOrders(Request $request)
    {
        $updateOrdersValidator = UpdateOrdersValidator::validateOrFail($request->all());
        $productId = $request->request->get('product_id');

        foreach ($updateOrdersValidator->get('items') as $position => $productItemId) {
            ProductItem::query()
                ->where('product_id', $productId)
                ->where('id', $productItemId)
                ->update(['order' => intval($position) + 1]);
        }

        if ($updateOrdersValidator->get('item_id') && $updateOrdersValidator->get('new_chapter_id')) {
            ProductItem::find($updateOrdersValidator->get('item_id'))
                ->update(['parent_id' => $updateOrdersValidator->get('new_chapter_id')]);
        }

        return JsonResponse::success('اطلاعات با موفقیت به روز رسانی شد');
    }

    public function addItem(Request $request)
    {
        $addItemValidator = AddItemValidator::validateOrFail($request->all());
        $product = Product::find($addItemValidator->get('course_id'));

        $chapter = ProductItem::find($addItemValidator->get('chapter_id'));
        if (in_array($chapter->type, [ProductItemType::Contest, ProductItemType::Assessment])) {
            $nextItemOrder = ProductItem::where('parent_id', $chapter->id)->count();
            if ($nextItemOrder > 0) {
                $nextItemOrder += 1;
            }
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'created_by' => UserService::userId(),
                'parent_id' => intval($chapter->id),
                'order' => $nextItemOrder,
            ]);
        } else {
            $productItem = new ProductItem([
                'type' => ProductItemType::from($addItemValidator->get('type')),
                'title' => $addItemValidator->get('title'),
                'created_by' => UserService::userId(),
                'parent_id' => intval($addItemValidator->get('chapter_id'))
            ]);
        }

        $product->items()->save($productItem);
        Enrollment::updateMainItemsCount($product);

        return JsonResponse::success('با موفقیت اضافه شد', [
            'id' => $productItem->id,
            'title' => $productItem->title,
            'description' => $productItem->description,
            'type' => $productItem->type->name
        ]);
    }

    public function remove(Request $request, Product $product)
    {
        try {
            $product->remove();

        } catch (\Exception $exception) {
            return JsonResponse::forbidden($exception->getMessage());
        }

        return JsonResponse::success('محصول مورد نظر با موفقیت حذف شد');
    }

    public function showProduct(Request $request, string $slug, ProductItem $productItem = null)
    {
        if (is_null($productItem)) {
            return $this->showVideoItem($request, $slug, $productItem);
        }

        return $this->showVideoItem($request, $slug, $productItem);
    }

    private function showVideoItem(Request $request, string $slug, ProductItem $productItem = null)
    {
        $isIndexProduct = is_null($productItem);
        $user = UserService::user();
        $darbaan = new DarbaanService();

        try {
            $data = $this->checkVideoScreenConditions($slug, $request->getClientIp(), $productItem);
            $darbaan->verify($user->id, $productItem->id);
            $productItemId = is_null($productItem->equal_to) ? $productItem->id : $productItem->equal_to;
            $userItem = UserItem::findByItemAndUser($user->id, $productItemId);
            $userTokenForFileUpload = generateStorageJWTToken($user->id);

            if ($user->can('manage_options')) {
                $wizard = EnrollmentWizard::fromUserAndProduct($user->id, $data['product']);
            } else {
                $wizard = EnrollmentWizard::fromEnrollment($data['enrollment']);
            }

            $chapters = $wizard->getChaptersWithLogs();
            $stats = $wizard->getStats();

            $productScreenDTO = ProductScreenDTO::fromController([
                'user' => $user,
                'product' => $data['product'],
                'productItem' => $productItem,
                'chapters' => $chapters,
                'stats' => $stats,
                'userItem' => $userItem,
                'userToken' => $userTokenForFileUpload,
                'enrollment' => $data['enrollment'],
                'isIndexProduct' => $isIndexProduct,
            ]);

            return WebResponse::appView("app.product.screen.course.index", compact('productScreenDTO'));
        } catch (\Exception $exception) {
            return WebResponse::appView('app.errors.access', ['errorMessage' => $exception->getMessage()]);
        }
    }

    private function showKataItem(Request $request, ProductItem $productItem)
    {
        /** @var Question $kata */
        $kata = Question::query()->where('product_item_id', $productItem->id)->first();
        if ($request->get('start') && is_null($kata->answerForUser(UserService::user()))) {
            $kata->answer(UserService::user())->save();
        }
        $answer = $kata->answerForUser(UserService::userId());
        return WebResponse::appView('app.assessment.kata.screen', compact('productItem', 'kata', 'answer'));
    }

    private function checkVideoScreenConditions(string $slug, string $clientIp, ProductItem $productItem = null): array
    {
        $user = UserService::user();

        /** @var Product $product */
        $product = Product::query()->with(['items' => function ($query) {
            $query->whereNotNull('published_at');
        }])->where('slug', $slug)->first();

        if (!$product) {
            throw ProductApplicationException::couldNotFindProductItem();
        }
        if (!$product->hasNonChapterPublishedItems()) {
            throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
        }

        $enrollment = Enrollment::findByUserAndProduct($user->id, $product->id);

        if (is_null($productItem)) {
            $productItem = $product->first_item()->id;
        }

        if (!$enrollment && !AccessService::isAdmin()) {
            if (ChapterEnrollment::exists($user->id, $productItem->parent_id)) {
                WebResponse::redirect("/app/chapter/$productItem->parent_id/item/$productItem->id");
            }
            throw EnrollmentApplicationException::userDoesNotHaveAccessToProduct();
        }

        if ($enrollment && !$product->isAvailableForEnrollment($enrollment)) {
            throw ProductApplicationException::couldNotAccessProductItemCauseOfProductDoesNotHaveAnyItem();
        }

        if ($productItem) {
            UserItem::visited($user, $productItem, Ip::fromString($clientIp));
        }

        return [
            'product' => $product,
            'enrollment' => $enrollment,
        ];
    }

    private function addDefaultItemsIfItIsAssessment(Request $request, Product $product, ProductItem $chapter, $type)
    {
        $certificationItems = [
            0 => [
                'type' => ProductItemType::Intro->value,
                'title' => 'معرفی',
            ],
            1 => [
                'type' => ProductItemType::Quiz->value,
                'title' => 'آزمون سطح ساده',
            ],
            2 => [
                'type' => ProductItemType::Quiz->value,
                'title' => 'آزمون سطح متوسط',
            ],
            3 => [
                'type' => ProductItemType::Quiz->value,
                'title' => 'آزمون سطح سخت',
            ],
            4 => [
                'type' => ProductItemType::Quiz->value,
                'title' => 'آزمون سطح چالشی',
            ],
            5 => [
                'type' => ProductItemType::Kata->value,
                'title' => 'کاتا سطح چالشی',
            ],
            6 => [
                'type' => ProductItemType::Interview->value,
                'title' => 'مصاحبه',
            ],
        ];

        if (in_array($type, [ProductItemType::ASSESSMENT(), ProductItemType::CONTEST()])) {
            $request->request->add(['course_id' => $product->id]);
            foreach ($certificationItems as $order => $item) {
                if ($item['type'] == 'quiz') {
                    if (in_array($item['type'] . $order, $request->request->get('certificationItems'))) {
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                } else {
                    if (in_array($item['type'], $request->request->get('certificationItems'))) {
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                }
            }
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
            'starts_at' => $productInfo->getStartsAt(),
            'sale_starts_at' => $productInfo->getSaleStartsAt(),
            'access_type' => ProductAccessType::from($productInfo->getAccessType()),
            'category_id' => $productInfo->getCategoryId(),
            'pre_reqs' => $productInfo->getPreReqs(),
            'tags' => $productInfo->getTags(),
            'gift_products' => $productInfo->getGiftProducts(),
            'estimated_time' => $productInfo->getEstimatedTime(),
//                        'teacher_id' => $productInfo->getTeacher1Id(),
//                        'teacher_share' => $productInfo->get_teacher_share(),
//                        'teacher2_id' => $productInfo->get_teacher2_id(),
//                        'teacher2_share' => $productInfo->get_teacher2_share(),
//                        'teacher3_id' => $productInfo->get_teacher3_id(),
//                        'teacher3_share' => $productInfo->get_teacher3_share(),
            'banner_url' => $productInfo->getBannerFile(),
            'catalogue_url' => $productInfo->getCatalogueFile(),
            'price' => $productInfo->getPrice(),
            'status' => ProductStatus::from($productInfo->getStatus()),
            'demo_items' => $productInfo->getDemoItems(),
            'is_on_sale' => $productInfo->getIsOnSale(),
            'interviewer_ids' => $productInfo->getInterviewerIds(),
            'requires_crm' => $productInfo->getRequiresCrm(),
        ]);
    }
}
