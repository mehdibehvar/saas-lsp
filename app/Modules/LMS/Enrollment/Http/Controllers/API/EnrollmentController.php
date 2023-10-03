<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentStatus;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Services\EnrollmentRichCollector;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    private EnrollmentRichCollector $enrollmentRichCollector;

    public function __construct()
    {
        $this->enrollmentRichCollector = new EnrollmentRichCollector();
    }

    public function rich(Request $request)
    {
        return JsonResponse::success('', $this->enrollmentRichCollector->fromRequest($request)->result());
    }

    public function list(Request $request)
    {
        $apiDto = APIDTO::fromRequest($request);
        $enrollments = $apiDto->filterInstance(new EnrollmentFilter());

        if ($request->has('order_by')) {
            $enrollments = $enrollments->orderBy('id', $request->get('order_by'));
        }

        $enrollments = $enrollments->paginate($request->get('per_page') ?? config('pagination.default_per_page'), $apiDto->getColumns());

        return JsonResponse::success('', ($enrollments?->toArray() ?? []));
    }

    public function find(Request $request, $id)
    {
        $apiDto = APIDTO::fromRequest($request);
        $enrollmentFilter = new EnrollmentFilter();
        $enrollment = $enrollmentFilter
            ->with($apiDto->getWith())
            ->cloneQuery()
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->find($id);

        return JsonResponse::success('', ($enrollment?->toArray() ?? []));
    }

    public function getEnrollments(Request $request)
    {
        $enrollments = Enrollment
            ::with(['entity', 'entity.publishedItems'])
            ->where('user_id', UserService::userId())
            ->whereNull('refunded_at')
            ->where('is_active', true)
            ->orderByDesc('last_log_date')
            ->paginate($request->get('per_page') ?? config('pagination.default_per_page'));

        UserEnrollmentsResource::collection($enrollments);

        return JsonResponse::success('', $enrollments->toArray());
    }

    public function getEnrollmentByUserAndProduct(Request $request, Product $product)
    {
        return JsonResponse::success('', Enrollment::findByUserAndProduct($request->user()->id, $product->id)?->toArray() ?? []);
    }

    public function findEnrollmentByProductItem(Request $request, ProductItem $productItem)
    {
        $product = $productItem->product;

        $enrollment = Enrollment::findByUserAndProduct(UserService::userId(), $product->id);
        if ($enrollment) {
            return JsonResponse::success('', [
                'has_access' => true
            ]);
        }

        $chapterEnrollment = ChapterEnrollment::findByUserAndChapter(UserService::userId(), $productItem->parent_id);

        if ($chapterEnrollment) {
            return JsonResponse::success('', [
                'has_access' => true
            ]);
        }

        return JsonResponse::success('', [
            'has_access' => false,
        ]);
    }
}
