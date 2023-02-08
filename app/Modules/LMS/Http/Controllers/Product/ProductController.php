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
use Modules\LMS\Enums\ProductAgeRange;
use Modules\LMS\Enums\ProductItemType;
use Modules\LMS\Enums\ProductStatus;
use Modules\LMS\Enums\ProductSupportType;
use Modules\LMS\Enums\ProductType;
use Modules\LMS\Exceptions\Business\EnrollmentApplicationException;
use Modules\LMS\Exceptions\Business\ProductApplicationException;
use Modules\LMS\Http\Filters\ProductsFilter;
use Modules\LMS\Services\EnrollmentWizard;
use Modules\LMS\Validators\Product\AddChapterValidator;
use Modules\LMS\Validators\Product\AddItemValidator;
use Modules\LMS\Validators\Product\UpdateOrCreateProductValidator;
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

        return WebResponse::appView('module.lms.product.list', compact('products'));
    }

    public function plans(Request $request, Product $product)
    {
        return WebResponse::appView('module.lms.product.forms.payment-plans', compact('product'));
    }

    public function add(Request $request)
    {
        $productTypes = ProductType::persianList();
        $accessTypes = ProductAccessType::persianList();
        $productStatuses = ProductStatus::persianList();
        $ageRange = ProductAgeRange::persianList();
        $supportType = ProductSupportType::persianList();

        return WebResponse::appView('module.lms.product.form-add-edit', compact('productTypes', 'accessTypes', 'productStatuses', 'ageRange', 'supportType'));
    }

    public function edit(Request $request, Product $product)
    {
        $productTypes = ProductType::persianList();
        $accessTypes = ProductAccessType::persianList();
        $productStatuses = ProductStatus::persianList();
        $ageRange = ProductAgeRange::persianList();
        $supportType = ProductSupportType::persianList();

        return WebResponse::appView('module.lms.product.form-add-edit', compact('productTypes', 'accessTypes', 'productStatuses', 'ageRange', 'supportType', 'product'));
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

    public function productItemsEditor(Request $request, $slug)
    {
        $product = Product::with('items')->whereSlug($slug)->first();
        if (!$product) {
            throw ProductApplicationException::couldNotFindProduct();
        }

        return WebResponse::appView('module.lms.product.product-editor', compact('product'));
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

            return WebResponse::appView('module.lms.product.screen.course.index', compact('productScreenDTO'));
        } catch (\Exception $exception) {
            return WebResponse::appView('module.lms.errors.access', ['errorMessage' => $exception->getMessage()]);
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
        return WebResponse::appView('module.lms.assessment.kata.screen', compact('productItem', 'kata', 'answer'));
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
        $certificationItems = ProductItemType::certificationDefaultItems();

        if (in_array($type, [ProductItemType::Assessment, ProductItemType::Contest])) {
            $request->add(['course_id' => $product->id]);
            foreach ($certificationItems as $order => $item) {
                if ($item['type'] == 'quiz') {
                    if (in_array($item['type'] . $order, $request->get('certificationItems'))) {
                        $request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                } else {
                    if (in_array($item['type'], $request->get('certificationItems'))) {
                        $request->request->add(['type' => $item['type'], 'title' => $item['title'], 'chapter_id' => $chapter->id]);
                        $this->addItem($request);
                    }
                }
            }
        }
    }
}
