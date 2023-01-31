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
use Modules\LMS\Transformers\Product\API\ChaptersResource;
use Modules\LMS\Validators\Product\UpdateOrCreateProductValidator;

class ProductController extends Controller
{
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
        $chapters = $chaptersFilter->search($request->get('s'))->get()->toArray();

        return JsonResponse::success('', $chapters);
    }

    public function items(Request $request, Product $product)
    {
        $chapters = ProductItem::where('type', ProductItemType::Chapter)
            ->whereNull('root_item')
            ->whereNull('parent_id')
            ->get();

        return ChaptersResource::collection($chapters);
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
