<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentLogType;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Services\EnrollmentRichCollector;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Services\ProductItemNavigationService;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    private EnrollmentRichCollector $enrollmentRichCollector;
    private UserProductService $userProductService;

    public function __construct()
    {
        $this->enrollmentRichCollector = new EnrollmentRichCollector();
        $this->userProductService      = new UserProductService();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->enrollmentRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $apiDto      = APIDTO::fromRequest($request);
        $enrollments = $apiDto->filterInstance(new EnrollmentFilter());

        if ($request->has('order_by')) {
            $enrollments = $enrollments->orderBy('id', $request->get('order_by'));
        }

        $enrollments = $enrollments->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($enrollments?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDto           = APIDTO::fromRequest($request);
        $enrollmentFilter = new EnrollmentFilter();
        $enrollment       = $enrollmentFilter
            ->with($apiDto->getWith())
            ->cloneQuery()
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->find($id);

        return JsonResponse::success('', ($enrollment?->toArray() ?? []));
    }

    public function getEnrollments(Request $request)
    {
        $enrollments = Enrollment::query()
            ->has('entity')
            ->where('entity_type', (new Product())->getMorphClass())
            ->where('user_id', Auth::id())
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->orderByDesc('last_log_date')
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        $enrollments->where('entity_type', '=', 'lms_products')
            ->load([
                'entity' => function ($query) {
                    $query->withCount([
                        'items as published_items_count_without_chapters_and_headings' => function ($query) {
                            $query->whereNotIn('type', [ProductItemType::Chapter, ProductItemType::Heading])
                                ->whereNotNull('published_at');
                        },
                    ]);
                },
                'entity.publishedItems',
                'entity.media' //@TODO lms_products & lms_product_items already have media relations but if we use other relations, we should change this eager loading
            ]);

        UserEnrollmentsResource::collection($enrollments);

        return JsonResponse::success('', $enrollments->toArray());
    }

    public function getEnrollmentByUserAndProduct(Request $request, Product $product)
    {
        return JsonResponse::success('', Enrollment::findByUserAndProduct($request->user()->id, $product->id)?->toArray() ?? []);
    }

    public function accessToItem(Request $request, ProductItem $productItem)
    {
        $chapterEnrollment = $this->userProductService->getEnrollment($productItem, Auth::user());
        if ($chapterEnrollment) {
            return JsonResponse::success('', [
                'has_access' => true,
                'enrollment' => $chapterEnrollment,
            ]);
        }

        $product = $productItem->product;
        if (null == $product) {
            return JsonResponse::error('دوره مورد نظر در دسترس نیست!');
        }

        $enrollment = Enrollment::findByUserAndProduct(Auth::id(), $product->id);
        if ($enrollment) {
            return JsonResponse::success('', [
                'has_access' => true,
                'enrollment' => $enrollment,
            ]);
        }

        return JsonResponse::success('', [
            'has_access' => false,
            'enrollment' => null,
        ]);
    }

    public function start(int $id): \Illuminate\Http\JsonResponse
    {
        $enrollment = Enrollment::query()
            ->has('entity')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $chapterService = (new ProductItemNavigationService());
        $chapter        = $chapterService->firstChapterOfProduct($enrollment->entity);
        $course         = $chapterService->firstCourseOfChapter($chapter);
        return JsonResponse::success('', ($course?->toArray() ?? []));
    }

    public function resume(int $id): \Illuminate\Http\JsonResponse
    {
        $enrollment = Enrollment::query()
            ->has('entity')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $type = EnrollmentLogType::Completed;
        if ($enrollment->progress_percent === 100) {
            $type = EnrollmentLogType::Visited;
        }

        $chapterService = (new ProductItemNavigationService());
        $course         = $chapterService->resumeCourse($enrollment, Auth::user(), $type);

        return JsonResponse::success('', ($course?->toArray() ?? []));
    }
}
